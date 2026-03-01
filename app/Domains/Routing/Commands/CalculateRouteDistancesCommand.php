<?php

namespace App\Domains\Routing\Commands;

use App\Domains\Routing\Models\RouteLocation;
use App\Domains\Routing\Models\RouteCalculation;
use App\Domains\Routing\Services\DistanceCalculationService;
use Illuminate\Console\Command;

class CalculateRouteDistancesCommand extends Command
{
    protected $signature = 'route:calculate-distances 
                          {--route-id= : Calculate distances for a specific route}
                          {--location-id= : Calculate distances from a specific location}
                          {--force : Force recalculation even if distances already exist}';

    protected $description = 'Calculate distances between route locations using Haversine formula';

    protected DistanceCalculationService $distanceService;

    public function __construct()
    {
        parent::__construct();
        $this->distanceService = new DistanceCalculationService();
    }

    public function handle(): int
    {
        $this->info('Starting distance calculation...');

        $routeId = $this->option('route-id');
        $locationId = $this->option('location-id');
        $force = $this->option('force');

        $query = RouteLocation::query();

        if ($routeId) {
            $query->where('route_id', $routeId);
            $this->info("Filtering by route ID: {$routeId}");
        }

        if ($locationId) {
            $query->where('id', $locationId);
            $this->info("Filtering by location ID: {$locationId}");
        }

        $locations = $query->orderBy('route_id')->orderBy('stop_order')->get();

        if ($locations->isEmpty()) {
            $this->warn('No route locations found with the specified criteria.');
            return 0;
        }

        $this->info("Found {$locations->count()} locations to process.");

        $calculationsCreated = 0;
        $calculationsSkipped = 0;

        // Group locations by route for efficient processing
        $locationsByRoute = $locations->groupBy('route_id');

        foreach ($locationsByRoute as $currentRouteId => $routeLocations) {
            $this->line("Processing route: {$currentRouteId}");

            $routeLocationsArray = $routeLocations->sortBy('stop_order')->values();

            // Calculate distances between consecutive locations
            for ($i = 0; $i < count($routeLocationsArray) - 1; $i++) {
                $location1 = $routeLocationsArray[$i];
                $location2 = $routeLocationsArray[$i + 1];

                // Check if calculation already exists
                $existing = RouteCalculation::query()
                    ->where('route_location_1', $location1->id)
                    ->where('route_location_2', $location2->id)
                    ->first();

                if ($existing && !$force) {
                    $calculationsSkipped++;
                    continue;
                }

                // Calculate distance
                $distance = $this->distanceService->calculateDistance(
                    $location1->latitude,
                    $location1->longitude,
                    $location2->latitude,
                    $location2->longitude
                );

                // Create or update the calculation record
                RouteCalculation::updateOrCreate(
                    [
                        'route_location_1' => $location1->id,
                        'route_location_2' => $location2->id,
                    ],
                    [
                        'distance' => round($distance, 2),
                    ]
                );

                $calculationsCreated++;
                $this->line("  Distance from {$location1->address} to {$location2->address}: {$distance} km");
            }
        }

        $this->info("Distance calculations completed!");
        $this->line("Created/Updated: {$calculationsCreated}");
        $this->line("Skipped: {$calculationsSkipped}");

        return 0;
    }
}
