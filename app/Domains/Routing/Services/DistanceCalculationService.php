<?php

namespace App\Domains\Routing\Services;

/**
 * Service for calculating distances between geographic coordinates
 * using the Haversine formula
 */
class DistanceCalculationService
{
    /**
     * Earth's radius in kilometers
     */
    private const EARTH_RADIUS_KM = 6371;

    /**
     * Calculate distance between two coordinates using Haversine formula
     *
     * @param float $latitude1 Starting latitude
     * @param float $longitude1 Starting longitude
     * @param float $latitude2 Ending latitude
     * @param float $longitude2 Ending longitude
     * @return float Distance in kilometers
     */
    public function calculateDistance(
        float $latitude1,
        float $longitude1,
        float $latitude2,
        float $longitude2
    ): float {
        // Convert degrees to radians
        $lat1 = deg2rad($latitude1);
        $lon1 = deg2rad($longitude1);
        $lat2 = deg2rad($latitude2);
        $lon2 = deg2rad($longitude2);

        // Haversine formula
        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat / 2) * sin($dlat / 2) +
             cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_KM * $c;
    }
}
