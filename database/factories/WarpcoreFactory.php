<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Warpcore>
 */
class WarpcoreFactory extends Factory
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
            'serial_no' => $this->faker->uuid(),
            'overhauled_at' => $this->faker->date(),
            'output' => $this->faker->numberBetween(0, ),
        ];
    }
}
