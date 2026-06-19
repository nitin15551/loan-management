<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'mobile_number' => $this->faker->unique()->numerify('##########'),
            'email' => $this->faker->unique()->safeEmail(),
            'pan_number' => $this->faker->unique()->regexify('[A-Z]{5}[0-9]{4}[A-Z]{1}'),
            'aadhar_number' => $this->faker->unique()->regexify('[0-9]{12}'),
            'monthly_income' => $this->faker->numberBetween(20000, 200000)
        ];
    }
}
