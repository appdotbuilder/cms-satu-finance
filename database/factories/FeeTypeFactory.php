<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FeeType>
 */
class FeeTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $feeTypes = [
            ['name' => 'Registration', 'amount' => 500.00],
            ['name' => 'Tuition', 'amount' => 2500.00],
            ['name' => 'Hostel', 'amount' => 800.00],
            ['name' => 'Transport', 'amount' => 300.00],
            ['name' => 'Library', 'amount' => 100.00],
            ['name' => 'Lab', 'amount' => 200.00],
            ['name' => 'Sports', 'amount' => 150.00],
        ];

        $feeType = fake()->randomElement($feeTypes);

        return [
            'name' => $feeType['name'],
            'description' => fake()->sentence(),
            'amount' => $feeType['amount'],
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }

    /**
     * Indicate that the fee type is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the fee type is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}