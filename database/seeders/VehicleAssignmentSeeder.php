<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Fleet\Models\VehicleAssignment;

class VehicleAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VehicleAssignment::factory()->count(10)->create();
    }
}
