<?php

namespace Database\Factories;

use App\Domains\Routing\Models\RouteLocation;
use App\Domains\Routing\Enums\RouteTypes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Routing\Models\RouteLocation>
 */
class RouteLocationFactory extends Factory
{
    protected $model = RouteLocation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stop_order' => $this->faker->numberBetween(1, 15),
            // Constrained to fit within decimal(10, 8): max 2 digits before decimal
            'latitude' => $this->faker->randomFloat(8, -90, 90),
            'longitude' => $this->faker->randomFloat(8, -99, 99),
            'address' => $this->faker->streetAddress(),
            'type' => $this->faker->randomElement([
                RouteTypes::PICKUP->value,
                RouteTypes::DELIVERY->value,
                RouteTypes::REFUEL->value,
                RouteTypes::DEPOT->value,
            ]),
            'arrival_estimated_at' => $this->faker->optional(0.7)->dateTime(),
            'arrival_actual_at' => $this->faker->optional(0.4)->dateTime(),
        ];
    }

    public function pickup(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => RouteTypes::PICKUP->value,
        ]);
    }

    public function delivery(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => RouteTypes::DELIVERY->value,
        ]);
    }

    public function refuel(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => RouteTypes::REFUEL->value,
        ]);
    }

    public function depot(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => RouteTypes::DEPOT->value,
        ]);
    }
}
