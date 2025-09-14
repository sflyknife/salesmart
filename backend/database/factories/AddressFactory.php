<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'           => $this->faker->optional()->word,
            'address1'        => $this->faker->streetAddress,
            'address2'        => $this->faker->optional()->secondaryAddress,
            'city'            => $this->faker->city,
            'suburb'          => $this->faker->citySuffix,
            'region'          => $this->faker->optional()->state,
            'postcode'        => $this->faker->postcode,
            'targetable_type' => $this->faker->randomElement(['App\Models\Client', 'App\Models\Service']),
            'targetable_id'   => $this->faker->numberBetween(1, 100),
            'is_public'       => $this->faker->boolean,
        ];
    }
}
