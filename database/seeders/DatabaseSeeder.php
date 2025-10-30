<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create or update users to avoid duplicate errors
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin', 'password' => Hash::make('111111'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'user@vd1.com'],
            ['name' => 'User', 'password' => Hash::make('password'), 'role' => 'user']
        );

        // Seed administrative units (VN Provinces/Districts/Wards)
        $this->call([
            ProvinceSeeder::class,
            DistrictSeeder::class,
            WardSeeder::class,
        ]);
    }
}
