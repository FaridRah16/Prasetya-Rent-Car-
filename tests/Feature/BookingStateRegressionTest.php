<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingStateRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_manual_payment_proof_pending_review_is_not_auto_cancelled(): void
    {
        $booking = $this->booking([
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_proof' => 'payments/proof.jpg',
            'payment_proof_uploaded_at' => now()->subHour(),
            'payment_window_started_at' => now()->subHours(2),
        ]);
        $booking->forceFill([
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHour(),
        ])->save();

        $this->assertFalse($booking->fresh()->isPaymentExpired());

        Artisan::call('bookings:expire-pending');

        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_admin_reject_payment_returns_booking_to_pending_with_new_payment_window(): void
    {
        Storage::fake('local');

        $booking = $this->booking([
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_proof' => 'payments/proof.jpg',
            'payment_proof_uploaded_at' => now()->subHour(),
            'payment_window_started_at' => now()->subHours(2),
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.bookings.rejectPayment', $booking->id))
            ->assertRedirect();

        $booking->refresh();

        $this->assertSame('pending', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertNull($booking->payment_proof);
        $this->assertNull($booking->payment_proof_uploaded_at);
        $this->assertFalse($booking->isPaymentExpired());
    }

    public function test_customer_cannot_book_pickup_time_in_the_past_today(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-04 15:00:00'));

        $customer = User::factory()->create();
        $customer->forceFill(['verification_status' => 'verified'])->save();

        $this->actingAs($customer)
            ->post(route('customer.bookings.store'), [
                'car_id' => $this->car()->id,
                'start_date' => '2026-07-04',
                'pickup_time' => '08:00',
                'end_date' => '2026-07-04',
                'return_time' => '10:00',
                'pickup_location' => 'Jakarta',
                'dropoff_location' => 'Jakarta',
            ])
            ->assertSessionHasErrors(['pickup_time']);
    }

    public function test_driver_cannot_start_task_before_pickup_schedule(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-04 15:00:00'));

        $driverUser = $this->driverUser();
        $car = $this->car();
        $booking = $this->booking([
            'car_id' => $car->id,
            'driver_id' => $driverUser->id,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'start_date' => '2026-07-05',
            'pickup_time' => '08:00',
            'end_date' => '2026-07-06',
            'return_time' => '08:00',
        ]);

        $this->actingAs($driverUser)
            ->post(route('driver.tasks.start', $booking->id))
            ->assertRedirect();

        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertSame('available', $car->fresh()->status);
        $this->assertSame('available', Driver::where('user_id', $driverUser->id)->first()->status);
    }

    public function test_admin_cannot_delete_driver_with_active_assigned_booking(): void
    {
        $driverUser = $this->driverUser();
        $booking = $this->booking([
            'driver_id' => $driverUser->id,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.users.destroy', $driverUser->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $driverUser->id]);
        $this->assertSame($driverUser->id, $booking->fresh()->driver_id);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function driverUser(): User
    {
        $driverUser = User::factory()->create();
        $driverUser->forceFill(['role' => 'driver'])->save();

        Driver::create([
            'user_id' => $driverUser->id,
            'license_number' => 'SIM-' . $driverUser->id,
            'status' => 'available',
        ]);

        return $driverUser;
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
            'payment_window_started_at' => now(),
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
            'transmission' => 'Automatic',
            'fuel' => 'Bensin',
        ], $overrides));
    }
}
