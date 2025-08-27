<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $labPayments = [
            [
                'lab_order_id' => 1,
                'amount' => 270.00,
                'payment_method' => 'bank_transfer',
                'payment_date' => '1403-06-20',
                'status' => 'completed',
                'reference_number' => 'LAB001',
                'notes' => 'پرداخت کامل سفارش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lab_order_id' => 2,
                'amount' => 125.00,
                'payment_method' => 'cash',
                'payment_date' => '1403-06-16',
                'status' => 'partial',
                'reference_number' => 'LAB002',
                'notes' => 'پیش‌پرداخت ۵۰٪',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lab_order_id' => 3,
                'amount' => 250.00,
                'payment_method' => 'card',
                'payment_date' => '1403-06-18',
                'status' => 'completed',
                'reference_number' => 'LAB003',
                'notes' => 'پرداخت فوری برای سفارش اورژانسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lab_order_id' => 5,
                'amount' => 80.00,
                'payment_method' => 'cash',
                'payment_date' => '1403-06-21',
                'status' => 'completed',
                'reference_number' => 'LAB005',
                'notes' => 'پرداخت در زمان تحویل',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($labPayments as $payment) {
            DB::table('lab_payments')->insert($payment);
        }
    }
}