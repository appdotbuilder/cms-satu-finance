<?php

namespace Database\Seeders;

use App\Models\FeeType;
use Illuminate\Database\Seeder;

class FeeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $feeTypes = [
            ['name' => 'Registration', 'description' => 'Student registration fee', 'amount' => 500.00],
            ['name' => 'Tuition', 'description' => 'Semester tuition fee', 'amount' => 2500.00],
            ['name' => 'Hostel', 'description' => 'Hostel accommodation fee', 'amount' => 800.00],
            ['name' => 'Transport', 'description' => 'Transportation fee', 'amount' => 300.00],
            ['name' => 'Library', 'description' => 'Library access and services', 'amount' => 100.00],
            ['name' => 'Lab', 'description' => 'Laboratory usage fee', 'amount' => 200.00],
            ['name' => 'Sports', 'description' => 'Sports and recreational activities', 'amount' => 150.00],
            ['name' => 'Others', 'description' => 'Miscellaneous fees', 'amount' => 50.00],
        ];

        foreach ($feeTypes as $feeType) {
            FeeType::create($feeType);
        }
    }
}