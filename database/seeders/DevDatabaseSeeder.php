<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DevDatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            DriverSeeder::class,
            VehicleSeeder::class,
            DriverShiftSeeder::class,
            VehicleSeeder::class,
            VehicleAssignmentSeeder::class,
        ]);
    }
}
