<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $invoiceDate = fake()->dateTimeBetween('-6 months', 'now');
        $dueDate = fake()->dateTimeBetween($invoiceDate, '+2 months');
        $totalAmount = fake()->randomFloat(2, 500, 5000);
        $paidAmount = fake()->randomFloat(2, 0, $totalAmount);

        return [
            'student_id' => Student::factory(),
            'invoice_date' => $invoiceDate,
            'due_date' => $dueDate,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'status' => $this->determineStatus($totalAmount, $paidAmount, $dueDate),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Determine invoice status based on amounts and dates.
     */
    protected function determineStatus(float $totalAmount, float $paidAmount, $dueDate): string
    {
        if ($paidAmount >= $totalAmount) {
            return 'paid';
        } elseif ($paidAmount > 0) {
            return 'partial';
        } elseif ($dueDate < now()) {
            return 'overdue';
        } else {
            return 'pending';
        }
    }

    /**
     * Indicate that the invoice is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid_amount' => 0.00,
            'status' => 'pending',
            'due_date' => fake()->dateTimeBetween('now', '+2 months'),
        ]);
    }

    /**
     * Indicate that the invoice is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid_amount' => $attributes['total_amount'],
            'status' => 'paid',
        ]);
    }

    /**
     * Indicate that the invoice is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid_amount' => 0.00,
            'status' => 'overdue',
            'due_date' => fake()->dateTimeBetween('-2 months', '-1 day'),
        ]);
    }
}