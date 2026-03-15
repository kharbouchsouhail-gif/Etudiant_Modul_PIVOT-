<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\modul>
 */
class modulFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "title" => fake()->word(),//genere un mot
            "descreption" => fake()->sentence(12),//lorem isput .....
            "coiffetion" => fake()->numberBetween(1, 5)
        ];
    }
}
