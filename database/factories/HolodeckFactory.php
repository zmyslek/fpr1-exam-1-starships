<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Holodeck>
 */
class HolodeckFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->word(),
            'serial_no' => $this->faker->unique()->bothify('HD-####'),
            'sw_version' => $this->faker->numberBetween(0, 0),
        ];
    }
}
