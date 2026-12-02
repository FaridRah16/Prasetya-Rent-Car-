<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin Prasetya',
            'email' => 'admin@prasetyarentcar.com',
            'password' => 'password', // Cast 'hashed' di model otomatis meng-hash password
            'role' => 'admin',
            'phone' => '08123456789',
        ]);

        // Create Drivers
        $driver1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@driver.com',
            'password' => 'password', // Cast 'hashed' di model otomatis meng-hash password
            'role' => 'driver',
            'phone' => '08234567890',
        ]);

        Driver::create([
            'user_id' => $driver1->id,
            'license_number' => 'B123456789',
            'status' => 'available',
        ]);

        $driver2 = User::create([
            'name' => 'Agus Wijaya',
            'email' => 'agus@driver.com',
            'password' => 'password', // Cast 'hashed' di model otomatis meng-hash password
            'role' => 'driver',
            'phone' => '08345678901',
        ]);

        Driver::create([
            'user_id' => $driver2->id,
            'license_number' => 'B987654321',
            'status' => 'available',
        ]);

        // Create Customers
        // Sudah terverifikasi admin — dapat langsung memesan
        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@customer.com',
            'password' => 'password', // Cast 'hashed' di model otomatis meng-hash password
            'role' => 'customer',
            'phone' => '08456789012',
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);

        // Mengajukan verifikasi, menunggu konfirmasi admin
        User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@customer.com',
            'password' => 'password', // Cast 'hashed' di model otomatis meng-hash password
            'role' => 'customer',
            'phone' => '08567890123',
            'verification_status' => 'pending',
        ]);

        // Belum terverifikasi — belum bisa memesan
        User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@customer.com',
            'password' => 'password', // Cast 'hashed' di model otomatis meng-hash password
            'role' => 'customer',
            'phone' => '08678901234',
            'verification_status' => 'unverified',
        ]);

        $this->call(CarsFromProfileSeeder::class);
    }
}
