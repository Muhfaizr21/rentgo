<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan semua seeder utama di sini
        $this->call([
            AdminUserSeeder::class,
            VehicleSeeder::class,
        ]);
    }
}
