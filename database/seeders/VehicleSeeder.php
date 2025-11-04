<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::create([
  'name'=>'Mercedes',
  'slug'=>'mercedes',
  'price'=>25,
  'fuel'=>'Petrol',
  'seats'=>5,
  'transmission'=>'Automat',
  'image'=>'vehicles/mercedes.jpg',
  'excerpt'=>'Comfortable sedan...'
]);
    }
}
