<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Domains\Fleet\Enums\LisenceType;
use App\Domains\Fleet\Models\Driver;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Fleet\Models\Driver>
 */
class DriverFactory extends Factory
{
    protected $model = Driver::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lisenceTypes = LisenceType::cases();
        return [
            'full_name' => $this->faker->name(),
            'phone_number' => $this->faker->phoneNumber(),
            'license_type' => $this->faker->randomElement($lisenceTypes),
            'home_base_location' => $this->faker->city(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
