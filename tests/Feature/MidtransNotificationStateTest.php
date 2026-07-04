<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransNotificationStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_c1_settlement_does_not_reopen_cancelled_booking(): void
    {
        $booking = $this->booking([
            'order_id' => 'ORDER-CANCELLED',
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
        ]);

        $result = MidtransService::handleNotification([
            'order_id' => 'ORDER-CANCELLED',
            'transaction_status' => 'settlement',
            'gross_amount' => '350000.00',
        ]);

        $booking->refresh();

        $this->assertTrue($result['success']);
        $this->assertTrue($result['ignored']);
        $this->assertSame('cancelled', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertSame('settlement', $booking->midtrans_response['transaction_status']);
    }

    public function test_c2_refund_cancels_ongoing_booking_and_releases_resources(): void
    {
        $driverUser = User::factory()->create();
        $driverUser->forceFill(['role' => 'driver'])->save();
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'license_number' => 'SIM-REFUND-1',
            'status' => 'on_duty',
        ]);

        $car = $this->car(['status' => 'rented']);
        $booking = $this->booking([
            'order_id' => 'ORDER-REFUND',
            'car_id' => $car->id,
            'driver_id' => $driverUser->id,
            'status' => 'ongoing',
            'payment_status' => 'paid',
        ]);

        $result = MidtransService::handleNotification([
            'order_id' => 'ORDER-REFUND',
            'transaction_status' => 'refund',
            'gross_amount' => '350000.00',
        ]);

        $booking->refresh();
        $car->refresh();
        $driver->refresh();

        $this->assertTrue($result['success']);
        $this->assertSame('cancelled', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertSame('available', $car->status);
        $this->assertSame('available', $driver->status);
    }

    private function booking(array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'user_id' => User::factory()->create()->id,
            'car_id' => $overrides['car_id'] ?? $this->car()->id,
            'driver_id' => null,
            'start_date' => now()->toDateString(),
            'pickup_time' => '08:00',
            'end_date' => now()->addDay()->toDateString(),
            'return_time' => '08:00',
            'total_days' => 1,
            'total_price' => 350000,
            'pickup_location' => 'Jakarta',
            'dropoff_location' => 'Jakarta',
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ], $overrides));
    }

    private function car(array $overrides = []): Car
    {
        return Car::create(array_merge([
            'name' => 'Toyota Avanza',
            'brand' => 'Toyota',
            'type' => 'MPV',
            'year' => 2024,
            'color' => 'Putih',
            'plate_number' => 'B ' . fake()->unique()->numberBetween(1000, 9999) . ' TST',
            'price_per_day' => 350000,
            'status' => 'available',
            'seats' => 7,
        ], $overrides));
    }
}
