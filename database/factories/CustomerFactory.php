<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'is_business' => fake()->boolean(30),
        ];
    }

    
    /**
     * Indicate that the customer is a business customer.
     */
    public function business(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_business' => true,
            'name' => fake()->company(),
        ]);
    }

    /**
     * Indicate that the customer is a regular customer.
     */
    public function individual(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_business' => false,
            'name' => fake()->name(),
        ]);
    }
}
