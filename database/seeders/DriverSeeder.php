<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Fleet\Models\Driver;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Driver::factory()->count(10)->create();
    }
}
