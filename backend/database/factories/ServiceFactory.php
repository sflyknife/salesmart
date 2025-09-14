<?php

namespace Database\Factories;

use App\Models\TaxCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'         => $this->faker->words(3, true),
            'description'   => $this->faker->optional()->sentence(),
            'rate'          => $this->faker->numberBetween(100, 10000), // Rate in cents
            'tax_inclusive' => $this->faker->boolean,
            'tax_code_id'   => TaxCode::factory(),
            'unit'          => $this->faker->randomElement(['hour', 'each']),
        ];
    }
}
