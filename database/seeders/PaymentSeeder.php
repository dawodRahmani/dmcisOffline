<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            [
                'patient_id' => 1,
                'amount' => 70.00,
                'payment_method' => 'cash',
                'payment_date' => '1403-06-15',
                'status' => 'completed',
                'notes' => 'پرداخت نقدی برای معاینه و جرم‌گیری',
                'receipt_number' => 'RCP001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'amount' => 120.00,
                'payment_method' => 'card',
                'payment_date' => '1403-06-16',
                'status' => 'completed',
                'notes' => 'پرداخت کارتی برای درمان کامل',
                'receipt_number' => 'RCP002',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'amount' => 150.00,
                'payment_method' => 'cash',
                'payment_date' => '1403-06-17',
                'status' => 'pending',
                'notes' => 'پیش‌پرداخت برای درمان پریودنتال',
                'receipt_number' => 'RCP003',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'amount' => 200.00,
                'payment_method' => 'installment',
                'payment_date' => '1403-06-18',
                'status' => 'partial',
                'notes' => 'اولین قسط ارتودنسی',
                'receipt_number' => 'RCP004',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'amount' => 120.00,
                'payment_method' => 'card',
                'payment_date' => '1403-06-19',
                'status' => 'completed',
                'notes' => 'پرداخت برای سفیدکردن دندان',
                'receipt_number' => 'RCP005',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 1,
                'amount' => 225.00,
                'payment_method' => 'cash',
                'payment_date' => '1403-06-20',
                'status' => 'completed',
                'notes' => 'پرداخت برای پرکردن دندان‌ها',
                'receipt_number' => 'RCP006',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($payments as $payment) {
            DB::table('payments')->insert($payment);
        }
    }
}