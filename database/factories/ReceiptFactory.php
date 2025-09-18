<?php

namespace Database\Factories;

use App\Models\PaymentFund;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Receipt>
 */
class ReceiptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'payment_date' => fake()->dateTimeBetween('-3 months', 'now'),
            'total_amount' => fake()->randomFloat(2, 100, 3000),
            'payment_fund_id' => PaymentFund::factory(),
            'payment_method' => fake()->randomElement(['cash', 'bank_transfer', 'cheque', 'online']),
            'reference_number' => fake()->optional()->numerify('REF-####'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}