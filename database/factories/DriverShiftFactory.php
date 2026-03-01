<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Domains\Fleet\Models\Driver;
use App\Domains\Fleet\Models\DriverShift;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Fleet\Models\DriverShift>
 */
class DriverShiftFactory extends Factory
{
    protected $model = DriverShift::class;
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $driverIds = Driver::pluck('id')->toArray();
        return [
            'driver_id' => $this->faker->randomElement($driverIds),
            'start_time' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'end_time' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'break_duration_minutes' => $this->faker->numberBetween(0, 60),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
