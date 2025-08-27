<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $expenses = [
            [
                'title' => 'خرید تجهیزات دندانپزشکی',
                'description' => 'خرید ابزار و تجهیزات جدید برای کلینیک',
                'amount' => 1500.00,
                'type' => 'clinic_purchase',
                'expense_date' => '1403-06-10',
                'payment_method' => 'bank_transfer',
                'reference_number' => 'EXP001',
                'status' => 'approved',
                'created_by' => 1,
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'خرید مواد مصرفی',
                'description' => 'خرید آمالگام، کامپوزیت و سایر مواد',
                'amount' => 800.00,
                'type' => 'clinic_purchase',
                'expense_date' => '1403-06-12',
                'payment_method' => 'cash',
                'reference_number' => 'EXP002',
                'status' => 'approved',
                'created_by' => 1,
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'قبض برق کلینیک',
                'description' => 'پرداخت قبض برق ماهانه کلینیک',
                'amount' => 150.00,
                'type' => 'general',
                'expense_date' => '1403-06-13',
                'payment_method' => 'online',
                'reference_number' => 'EXP003',
                'status' => 'approved',
                'created_by' => 1,
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'حقوق پرسنل',
                'description' => 'پرداخت حقوق ماهانه کارکنان',
                'amount' => 3000.00,
                'type' => 'staff',
                'expense_date' => '1403-06-14',
                'payment_method' => 'bank_transfer',
                'reference_number' => 'EXP004',
                'status' => 'approved',
                'created_by' => 1,
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تعمیر و نگهداری',
                'description' => 'سرویس و تعمیر دستگاه رادیوگرافی',
                'amount' => 200.00,
                'type' => 'general',
                'expense_date' => '1403-06-15',
                'payment_method' => 'cash',
                'reference_number' => 'EXP005',
                'status' => 'approved',
                'created_by' => 1,
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($expenses as $expense) {
            DB::table('expenses')->insert($expense);
        }
    }
}