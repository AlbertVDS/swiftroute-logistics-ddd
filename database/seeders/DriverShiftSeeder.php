<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Fleet\Models\DriverShift;

class DriverShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DriverShift::factory()->count(10)->create();
    }
}
