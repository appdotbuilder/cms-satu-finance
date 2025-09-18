<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Receipt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReceiptItem>
 */
class ReceiptItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'receipt_id' => Receipt::factory(),
            'invoice_id' => Invoice::factory(),
            'amount_paid' => fake()->randomFloat(2, 50, 1000),
        ];
    }
}