<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Fleet\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::factory()->count(10)->create();
    }
}
