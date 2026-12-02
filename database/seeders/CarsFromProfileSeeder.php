<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CarsFromProfileSeeder extends Seeder
{
    public function run(): void
    {
        require base_path('Profile Company Prasetya/data/cars.php');

        foreach ($cars as $profileCar) {
            $sourceImage = base_path('Profile Company Prasetya/' . $profileCar['image']);
            $extension = pathinfo($sourceImage, PATHINFO_EXTENSION);
            $storedImage = 'cars/profile-' . $profileCar['id'] . '.' . strtolower($extension);

            if (is_file($sourceImage)) {
                Storage::disk('public')->put($storedImage, file_get_contents($sourceImage));
            }

            $description = $profileCar['description'];
            if (!empty($profileCar['features'])) {
                $description .= "\n\nFitur: " . implode(', ', $profileCar['features']);
            }

            Car::updateOrCreate(
                ['plate_number' => 'PROFILE-' . $profileCar['id']],
                [
                    'name' => $profileCar['name'],
                    'brand' => $profileCar['brand'],
                    'type' => $profileCar['type'],
                    'year' => $profileCar['year'],
                    'color' => $profileCar['color'],
                    'plate_number' => 'PROFILE-' . $profileCar['id'],
                    'price_per_day' => $profileCar['price_per_day'] ?? null,
                    'status' => $profileCar['status'] ?? 'available',
                    'image' => $storedImage,
                    'gallery' => null,
                    'seats' => $profileCar['seats'],
                    'luggage_capacity' => $profileCar['luggage_capacity'],
                    'transmission' => $profileCar['transmission'],
                    'fuel' => $profileCar['fuel'] === 'Electric Vehicle' ? 'Listrik' : trim($profileCar['fuel']),
                    'fuel_capacity' => null,
                    'description' => $description,
                ]
            );
        }
    }
}
