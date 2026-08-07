<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'car_id',
        'driver_id',
        'driver_type',
        'driver_fee',
        'start_date',
        'pickup_time',
        'end_date',
        'return_time',
        'total_days',
        'total_price',
        'pickup_location',
        'pickup_lat',
        'pickup_lng',
        'dropoff_location',
        'dropoff_lat',
        'dropoff_lng',
        'status',
        'payment_status',
        'payment_proof',
        'payment_proof_uploaded_at',
        'payment_window_started_at',
        'delivery_proof',
        'order_id',
        'snap_token',
        'payment_type',
        'payment_channel',
        'transaction_status',
        'transaction_time',
        'settlement_time',
        'payment_notification_sent_at',
        'gross_amount',
        'midtrans_response',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_price' => 'decimal:2',
            'driver_fee' => 'decimal:2',
            'payment_proof_uploaded_at' => 'datetime',
            'payment_window_started_at' => 'datetime',
            'transaction_time' => 'datetime',
            'settlement_time' => 'datetime',
            'payment_notification_sent_at' => 'datetime',
            'gross_amount' => 'decimal:2',
            'midtrans_response' => 'array',
        ];
    }

    /**
     * Get the user that owns the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the car that owns the booking.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get the driver for the booking.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Release car/driver when this booking leaves active usage.
     *
     * Confirmed future bookings do not hold resource status. Only another ongoing
     * booking should keep the car rented or driver on duty.
     */
    public function releaseResources(): void
    {
        $carStillInUse = self::where('car_id', $this->car_id)
            ->whereKeyNot($this->getKey())
            ->where('status', 'ongoing')
            ->exists();

        if (! $carStillInUse) {
            $this->car?->update(['status' => 'available']);
        }

        if (! $this->driver_id) {
            return;
        }

        $driverStillOnDuty = self::where('driver_id', $this->driver_id)
            ->whereKeyNot($this->getKey())
            ->where('status', 'ongoing')
            ->exists();

        if (! $driverStillOnDuty) {
            Driver::where('user_id', $this->driver_id)
                ->update(['status' => 'available']);
        }
    }

    /**
     * Scope booking yang masih menahan slot:
     * confirmed/ongoing, plus pending yang masih dalam window pembayaran
     * atau sudah upload bukti bayar dan sedang menunggu review admin.
     */
    public function scopeBlockingSlot($query)
    {
        $windowMinutes = (int) config('business.payment_window_minutes', 30);
        $cutoff = now()->subMinutes($windowMinutes)->toDateTimeString();

        return $query->where(function ($q) use ($cutoff) {
            $q->whereIn('status', ['confirmed', 'ongoing'])
              ->orWhere(function ($q2) use ($cutoff) {
                  $q2->where('status', 'pending')
                     ->where(function ($q3) use ($cutoff) {
                         $q3->whereNotNull('payment_proof_uploaded_at')
                            ->orWhereRaw('COALESCE(payment_window_started_at, created_at) >= ?', [$cutoff]);
                     });
              });
        });
    }

    /**
     * Check if booking is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if booking is confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    /**
     * Check if booking is ongoing.
     */
    public function isOngoing(): bool
    {
        return $this->status === 'ongoing';
    }

    /**
     * Check if booking is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if booking is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if payment is paid.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Check if payment is unpaid.
     */
    public function isUnpaid(): bool
    {
        return $this->payment_status === 'unpaid';
    }

    /**
     * Scope a query to only include pending bookings.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include confirmed bookings.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include ongoing bookings.
     */
    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    /**
     * Get the payment proof URL.
     */
    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof ? route('secure.payment', $this->id) : null;
    }

    public function pickupDateTime(): \Carbon\Carbon
    {
        $date = $this->start_date instanceof \Carbon\Carbon
            ? $this->start_date->format('Y-m-d')
            : (string) $this->start_date;

        return \Carbon\Carbon::parse($date . ' ' . ($this->pickup_time ?? '00:00:00'));
    }

    /**
     * Batas waktu pembayaran: dibuat + jendela waktu (menit) dari config.
     * Mengembalikan null jika booking tidak lagi menunggu pembayaran
     * (status bukan 'pending', sudah dibayar, atau bukti bayar sedang direview).
     */
    public function paymentDeadline(): ?\Carbon\Carbon
    {
        if ($this->status !== 'pending' || $this->payment_status !== 'unpaid') {
            return null;
        }

        if ($this->payment_proof_uploaded_at !== null) {
            return null;
        }

        $minutes = (int) config('business.payment_window_minutes', 30);
        $windowStartedAt = $this->payment_window_started_at ?? $this->created_at;

        return $windowStartedAt->copy()->addMinutes($minutes);
    }

    /**
     * Apakah batas waktu pembayaran sudah terlewati?
     */
    public function isPaymentExpired(): bool
    {
        $deadline = $this->paymentDeadline();

        return $deadline !== null && now()->greaterThan($deadline);
    }
}
