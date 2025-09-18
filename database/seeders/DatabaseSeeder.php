<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create fee types and payment funds first
        $this->call([
            FeeTypeSeeder::class,
            PaymentFundSeeder::class,
        ]);

        // Create an administrator user
        \App\Models\User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'role' => 'administrator',
        ]);

        // Create some students with user accounts
        $students = \App\Models\Student::factory(10)->create();
        
        foreach ($students->take(5) as $student) {
            \App\Models\User::factory()->create([
                'name' => $student->name,
                'email' => $student->email,
                'role' => 'student',
                'student_id' => $student->id,
            ]);
        }

        // Create some invoices with items
        $feeTypes = \App\Models\FeeType::all();
        $paymentFunds = \App\Models\PaymentFund::all();

        foreach ($students as $student) {
            // Create 2-3 invoices per student
            $invoices = \App\Models\Invoice::factory(random_int(2, 3))->create([
                'student_id' => $student->id,
            ]);

            foreach ($invoices as $invoice) {
                // Create 1-4 invoice items per invoice
                $itemCount = random_int(1, 4);
                $totalAmount = 0;

                for ($i = 0; $i < $itemCount; $i++) {
                    $feeType = $feeTypes->random();
                    $quantity = random_int(1, 2);
                    $amount = $feeType->amount;
                    $total = $amount * $quantity;
                    $totalAmount += $total;

                    \App\Models\InvoiceItem::factory()->create([
                        'invoice_id' => $invoice->id,
                        'fee_type_id' => $feeType->id,
                        'description' => $feeType->name,
                        'amount' => $amount,
                        'quantity' => $quantity,
                        'total' => $total,
                    ]);
                }

                $invoice->update(['total_amount' => $totalAmount]);

                // Create some payments (receipts) for some invoices
                if (fake()->boolean(60)) { // 60% chance of having a payment
                    $receipt = \App\Models\Receipt::factory()->create([
                        'student_id' => $student->id,
                        'payment_fund_id' => $paymentFunds->random()->id,
                        'total_amount' => $totalAmount * fake()->randomFloat(2, 0.3, 1),
                    ]);

                    \App\Models\ReceiptItem::factory()->create([
                        'receipt_id' => $receipt->id,
                        'invoice_id' => $invoice->id,
                        'amount_paid' => $receipt->total_amount,
                    ]);

                    // Update invoice paid amount and status
                    $invoice->update([
                        'paid_amount' => $receipt->total_amount,
                        'status' => $receipt->total_amount >= $totalAmount ? 'paid' : 'partial',
                    ]);
                }

                // Update invoice status based on due date
                if ($invoice->paid_amount == 0 && $invoice->due_date < now()) {
                    $invoice->update(['status' => 'overdue']);
                }
            }

            // Update student balance
            $student->updateBalance();
        }
    }
}
