<?php

namespace Database\Factories;

use App\Domains\Routing\Models\Route;
use App\Domains\Fleet\Models\Vehicle;
use App\Domains\Fleet\Models\Driver;
use App\Domains\Routing\Enums\RouteStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Routing\Models\Route>
 */
class RouteFactory extends Factory
{
    protected $model = Route::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'driver_id' => Driver::factory(),
            'status' => $this->faker->randomElement([
                RouteStatus::DRAFT->value,
                RouteStatus::OPTIMIZED->value,
                RouteStatus::ACTIVE->value,
                RouteStatus::COMPLETED->value,
            ]),
            'optimized_at' => $this->faker->optional(0.7)->dateTime(),
            'total_distance' => $this->faker->optional(0.8)->numberBetween(50, 500),
            'total_duration' => $this->faker->optional(0.8)->numberBetween(3600, 28800),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RouteStatus::DRAFT->value,
            'optimized_at' => null,
        ]);
    }

    public function optimized(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RouteStatus::OPTIMIZED->value,
            'optimized_at' => $this->faker->dateTime(),
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RouteStatus::ACTIVE->value,
            'optimized_at' => $this->faker->dateTimeBetween('-7 days'),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RouteStatus::COMPLETED->value,
            'optimized_at' => $this->faker->dateTimeBetween('-30 days', '-1 days'),
        ]);
    }
}
