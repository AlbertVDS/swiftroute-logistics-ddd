<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Routing\Models\Route;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create draft routes
        Route::factory()
            ->draft()
            ->count(5)
            ->create()
            ->each(function (Route $route) {
                $route->locations()->createMany(
                    $this->generateRouteLocations(3)
                );
            });

        // Create optimized routes
        Route::factory()
            ->optimized()
            ->count(8)
            ->create()
            ->each(function (Route $route) {
                $route->locations()->createMany(
                    $this->generateRouteLocations(5)
                );
            });

        // Create active routes
        Route::factory()
            ->active()
            ->count(10)
            ->create()
            ->each(function (Route $route) {
                $route->locations()->createMany(
                    $this->generateRouteLocations(8)
                );
            });

        // Create completed routes
        Route::factory()
            ->completed()
            ->count(15)
            ->create()
            ->each(function (Route $route) {
                $route->locations()->createMany(
                    $this->generateRouteLocations(rand(4, 10))
                );
            });
    }

    /**
     * Generate route location data for a route
     */
    private function generateRouteLocations(int $count): array
    {
        $locations = [];
        for ($i = 1; $i <= $count; $i++) {
            $locations[] = [
                'stop_order' => $i,
                'latitude' => fake()->randomFloat(8, -90, 90),
                'longitude' => fake()->randomFloat(8, -99, 99),
                'address' => fake()->streetAddress(),
                'type' => fake()->randomElement(['pickup', 'delivery', 'refuel', 'depot']),
                'arrival_estimated_at' => fake()->optional(0.8)->dateTime(),
                'arrival_actual_at' => fake()->optional(0.5)->dateTime(),
            ];
        }
        return $locations;
    }
}
