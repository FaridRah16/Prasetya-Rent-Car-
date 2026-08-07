<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    /**
     * Configure Midtrans global SDK state before transaction calls.
     */
    public static function configure(): void
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$clientKey = config('midtrans.client_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = config('midtrans.enable_3ds', true);

        if ($snapUrl = config('midtrans.snap_url')) {
            \Midtrans\Config::$snapUrl = $snapUrl;
        }
        if ($irisUrl = config('midtrans.iris_url')) {
            \Midtrans\Config::$irisUrl = $irisUrl;
        }
        if ($coreApiUrl = config('midtrans.core_api_url')) {
            \Midtrans\Config::$overrideNotifUrl = $coreApiUrl;
        }
    }

    /**
     * Create or reuse a Midtrans Snap token for a booking.
     *
     * One booking keeps one stable order_id during normal payment flow. A new
     * order_id is created only when explicitly forced.
     *
     * @throws \Exception
     */
    public static function createSnapToken(Booking $booking, bool $forceNew = false): string
    {
        self::configure();

        if (! $forceNew && $booking->order_id && $booking->snap_token) {
            return $booking->snap_token;
        }

        $booking->order_id = 'BOOKING-' . $booking->id . '-' . now()->timestamp . '-' . bin2hex(random_bytes(3));

        $grossAmount = (int) round($booking->total_price);
        $driverAmount = $booking->driver_id
            ? min((int) round($booking->driver_fee), $grossAmount)
            : 0;
        $carAmount = $grossAmount - $driverAmount;

        $transactionDetails = [
            'order_id' => $booking->order_id,
            'gross_amount' => $grossAmount,
        ];

        $customerDetails = [
            'first_name' => $booking->user->name,
            'email' => $booking->user->email,
            'phone' => $booking->user->whatsapp_number ?? '',
        ];

        $itemDetails = [
            [
                'id' => 'CAR-' . $booking->car_id,
                'price' => $carAmount,
                'quantity' => 1,
                'name' => 'Sewa: ' . trim($booking->car->brand . ' ' . $booking->car->name)
                    . ' (' . $booking->total_days . ' hari)',
            ],
        ];

        if ($booking->driver_id) {
            $driverLabel = $booking->driver_type === 'luar_kota' ? 'Luar Kota'
                : ($booking->driver_type === 'dalam_kota' ? 'Dalam Kota' : '');

            $itemDetails[] = [
                'id' => 'DRIVER-' . $booking->driver_id,
                'price' => $driverAmount,
                'quantity' => 1,
                'name' => trim('Driver: ' . $booking->driver->name
                    . ($driverLabel ? ' (' . $driverLabel . ', ' . $booking->total_days . ' hari)' : '')),
            ];
        }

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('customer.payment.finish', ['booking' => $booking->id]),
                'unfinish' => route('customer.payment.unfinish', ['booking' => $booking->id]),
                'error' => route('customer.payment.error', ['booking' => $booking->id]),
            ],
            'expiry' => [
                'duration' => (int) config('business.payment_window_minutes', 30),
                'unit' => 'minutes',
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $booking->update([
                'order_id' => $booking->order_id,
                'snap_token' => $snapToken,
                'gross_amount' => $transactionDetails['gross_amount'],
            ]);

            Log::info('Midtrans Snap token created', [
                'booking_id' => $booking->id,
                'order_id' => $booking->order_id,
            ]);

            return $snapToken;
        } catch (\Exception $e) {
            Log::error('Midtrans Snap token creation failed', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Process a Midtrans webhook/status response.
     */
    public static function handleNotification($notification): array
    {
        self::configure();

        $notification = (object) $notification;
        $orderId = $notification->order_id ?? null;
        $transactionStatus = $notification->transaction_status ?? null;
        $fraudStatus = $notification->fraud_status ?? null;

        Log::info('Midtrans notification received', [
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus,
        ]);

        if (! $orderId) {
            Log::warning('Midtrans notification missing order_id');

            return ['success' => false, 'message' => 'Missing order_id'];
        }

        $result = DB::transaction(function () use ($notification, $orderId, $transactionStatus, $fraudStatus) {
            $booking = Booking::where('order_id', $orderId)
                ->lockForUpdate()
                ->first();

            if (! $booking) {
                Log::warning('Midtrans notification: booking not found', ['order_id' => $orderId]);

                return ['success' => false, 'message' => 'Booking not found'];
            }

            $notificationData = self::notificationData($notification);

            if (in_array($booking->status, ['cancelled', 'completed'], true)) {
                $booking->update(self::rawNotificationData($notification));

                Log::warning('Midtrans notification ignored for terminal booking', [
                    'booking_id' => $booking->id,
                    'order_id' => $orderId,
                    'booking_status' => $booking->status,
                    'transaction_status' => $transactionStatus,
                ]);

                return ['success' => true, 'booking_id' => $booking->id, 'ignored' => true];
            }

            if ($booking->payment_status === 'paid'
                && ! in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
                $booking->update(self::rawNotificationData($notification));

                Log::info('Midtrans notification ignored for already paid booking', [
                    'booking_id' => $booking->id,
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                ]);

                return [
                    'success' => true,
                    'booking_id' => $booking->id,
                    'ignored' => true,
                ];
            }

            [$newPaymentStatus, $newBookingStatus] = self::mapTransactionStatus(
                $transactionStatus,
                $fraudStatus,
                $booking
            );

            if ($newPaymentStatus !== null || $newBookingStatus !== null) {
                $booking->update(array_merge($notificationData, [
                    'payment_status' => $newPaymentStatus ?? $booking->payment_status,
                    'status' => $newBookingStatus ?? $booking->status,
                ]));

                if ($newBookingStatus === 'cancelled') {
                    $booking->releaseResources();
                }

                Log::info('Midtrans notification: booking updated', [
                    'booking_id' => $booking->id,
                    'order_id' => $orderId,
                    'payment_status' => $newPaymentStatus,
                    'booking_status' => $newBookingStatus,
                    'transaction_status' => $transactionStatus,
                ]);
            } else {
                $booking->update($notificationData);
            }

            return [
                'success' => true,
                'booking_id' => $booking->id,
            ];
        });

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    private static function notificationData(object $notification): array
    {
        $data = [
            'payment_type' => $notification->payment_type ?? null,
            'payment_channel' => $notification->bank ?? ($notification->payment_type ?? null),
            'transaction_status' => $notification->transaction_status ?? null,
            'transaction_time' => $notification->transaction_time ?? null,
            'settlement_time' => $notification->settlement_time ?? null,
            'midtrans_response' => json_decode(json_encode($notification), true),
        ];

        if (isset($notification->gross_amount)) {
            $data['gross_amount'] = $notification->gross_amount;
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function rawNotificationData(object $notification): array
    {
        return [
            'midtrans_response' => json_decode(json_encode($notification), true),
        ];
    }

    /**
     * @return array{0: string|null, 1: string|null}
     */
    private static function mapTransactionStatus(?string $transactionStatus, ?string $fraudStatus, Booking $booking): array
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'accept'
                ? ['paid', $booking->status === 'pending' ? 'confirmed' : $booking->status]
                : [null, null],
            'settlement' => ['paid', $booking->status === 'pending' ? 'confirmed' : $booking->status],
            'pending', 'deny' => ['unpaid', $booking->status === 'pending' ? 'pending' : $booking->status],
            'expire', 'cancel', 'refund', 'partial_refund' => ['unpaid', 'cancelled'],
            default => [null, null],
        };
    }

    /**
     * Verify Midtrans notification signature.
     */
    public static function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $serverKey): string
    {
        return hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
    }
}
