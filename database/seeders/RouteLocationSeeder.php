<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Routing\Models\Route;
use App\Domains\Routing\Models\RouteLocation;

class RouteLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all routes and ensure they have locations
        Route::whereDoesntHave('locations')
            ->get()
            ->each(function (Route $route) {
                $locationCount = rand(3, 12);
                RouteLocation::factory()
                    ->count($locationCount)
                    ->for($route)
                    ->create()
                    ->each(function (RouteLocation $location, int $index) {
                        // Ensure stop order is sequential and starts from 1
                        $location->update(['stop_order' => $index + 1]);
                    });
            });
    }
}
