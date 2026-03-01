<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Domains\Fleet\Enums\FuelType;
use App\Domains\Fleet\Enums\VehicleStatus;
use App\Domains\Fleet\Models\Vehicle;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Fleet\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fuelTypes = FuelType::cases();
        $vehicleStatuses = VehicleStatus::cases();
        return [
            'license_plate' => $this->faker->unique()->regexify('[A-Z]{2}[0-9]{4}[A-Z]{2}'),
            'make_model' => $this->faker->word() . ' ' . $this->faker->word(),
            'max_weight_kg' => $this->faker->numberBetween(1000, 10000),
            'max_volume_m3' => $this->faker->numberBetween(1, 50),
            'fuel_type' => $this->faker->randomElement($fuelTypes),
            'status' => $this->faker->randomElement($vehicleStatuses),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
