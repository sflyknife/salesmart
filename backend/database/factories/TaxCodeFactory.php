<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TaxCode>
 */
class TaxCodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'       => $this->faker->word,
            'code'        => strtoupper($this->faker->unique()->lexify('TAX???')),
            'description' => $this->faker->optional()->sentence(),
            'percentage'  => $this->faker->numberBetween(0, 25), // Tax percentage (e.g., 0% to 25%)
        ];
    }
}
