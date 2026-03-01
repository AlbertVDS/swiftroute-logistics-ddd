<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Domains\Fleet\Models\Vehicle;
use App\Domains\Fleet\Models\Driver;
use App\Domains\Fleet\Models\VehicleAssignment;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Fleet\Models\VehicleAssignment>
 */
class VehicleAssignmentFactory extends Factory
{
    protected $model = VehicleAssignment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicleIds = Vehicle::pluck('id')->toArray();
        $driverIds = Driver::pluck('id')->toArray();
        return [
            'vehicle_id' => $this->faker->randomElement($vehicleIds),
            'driver_id' => $this->faker->randomElement($driverIds),
            'assigned_at' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'unassigned_at' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
