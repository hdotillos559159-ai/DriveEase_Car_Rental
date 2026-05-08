<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@carrent.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => 1,
            ]
        );


        // Staff user
        $staffUser = User::firstOrCreate(
            ['email' => 'staff@carrent.com'],
            [
                'name' => 'Staff Member',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'is_active' => true,
            ]
        );

        Staff::firstOrCreate(
            ['employee_id' => 'EMP-001'],
            [
                'user_id' => $staffUser->id,
                'department' => 'Operations',
                'phone' => '09171234567',
                'hire_date' => '2024-01-01',
            ]
        );

        // Customer user
        $custUser = User::firstOrCreate(
            ['email' => 'customer@carrent.com'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        Customer::firstOrCreate(
            ['license_number' => 'N01-23-456789'],
            [
                'user_id' => $custUser->id,
                'phone' => '09181234567',
                'address' => 'Davao City, Philippines',
                'license_expiry' => '2027-12-31',
                'id_proof_type' => 'national_id',
                'id_proof_number' => '1234-5678-9012',
            ]
        );

        // Sample cars
        $cars = [
            [
                'brand' => 'Toyota',
                'model' => 'Vios',
                'year' => 2023,
                'plate_number' => 'ABC 1234',
                'color' => 'White',
                'category' => 'sedan',
                'daily_rate' => 1500,
                'seats' => 5,
                'mileage' => 15000,
            ],
            [
                'brand' => 'Honda',
                'model' => 'CR-V',
                'year' => 2022,
                'plate_number' => 'DEF 5678',
                'color' => 'Silver',
                'category' => 'suv',
                'daily_rate' => 2500,
                'seats' => 7,
                'mileage' => 22000,
            ],
            [
                'brand' => 'Mitsubishi',
                'model' => 'Strada',
                'year' => 2023,
                'plate_number' => 'GHI 9012',
                'color' => 'Black',
                'category' => 'truck',
                'daily_rate' => 2000,
                'seats' => 5,
                'mileage' => 8000,
            ],
            [
                'brand' => 'Ford',
                'model' => 'EcoSport',
                'year' => 2022,
                'plate_number' => 'JKL 3456',
                'color' => 'Blue',
                'category' => 'economy',
                'daily_rate' => 1200,
                'seats' => 5,
                'mileage' => 30000,
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Alphard',
                'year' => 2023,
                'plate_number' => 'MNO 7890',
                'color' => 'Pearl',
                'category' => 'luxury',
                'daily_rate' => 5000,
                'seats' => 7,
                'mileage' => 5000,
            ],
        ];

        foreach ($cars as $car) {
            Car::firstOrCreate(
                ['plate_number' => $car['plate_number']],
                array_merge($car, [
                    'status' => 'available',
                    'fuel_type' => 'gasoline',
                    'transmission' => 'automatic',
                ])
            );
        }
    }
}