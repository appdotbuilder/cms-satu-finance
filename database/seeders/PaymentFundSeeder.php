<?php

namespace Database\Seeders;

use App\Models\PaymentFund;
use Illuminate\Database\Seeder;

class PaymentFundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentFunds = [
            ['name' => 'PTPTN', 'description' => 'Perbadanan Tabung Pendidikan Tinggi Nasional'],
            ['name' => 'MARA', 'description' => 'Majlis Amanah Rakyat'],
            ['name' => 'Yayasan Terengganu', 'description' => 'Terengganu State Foundation'],
            ['name' => 'Self-Funded', 'description' => 'Student pays from own funds'],
            ['name' => 'Scholarship', 'description' => 'Various scholarship programs'],
            ['name' => 'Company Sponsorship', 'description' => 'Corporate sponsorship programs'],
            ['name' => 'Others', 'description' => 'Other funding sources'],
        ];

        foreach ($paymentFunds as $fund) {
            PaymentFund::create($fund);
        }
    }
}