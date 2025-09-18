<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'identity_number' => fake()->unique()->numerify('##########'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'program' => fake()->randomElement([
                'Bachelor of Computer Science',
                'Bachelor of Information Technology',
                'Bachelor of Software Engineering',
                'Master of Computer Science',
                'Master of Information Technology'
            ]),
            'date_of_birth' => fake()->dateTimeBetween('-30 years', '-18 years'),
            'status' => fake()->randomElement(['active', 'inactive', 'graduated']),
            'balance' => fake()->randomFloat(2, 0, 10000),
        ];
    }

    /**
     * Indicate that the student is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the student is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    /**
     * Indicate that the student has graduated.
     */
    public function graduated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'graduated',
            'balance' => 0.00,
        ]);
    }
}