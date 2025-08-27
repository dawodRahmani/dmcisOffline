<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaboratorySeeder extends Seeder
{
    public function run(): void
    {
        $laboratories = [
            [
                'name' => 'آزمایشگاه دندانپزشکی پارس',
                'address' => 'تهران، خیابان ولیعصر، پلاک ۱۲۳',
                'phone' => '021-88776655',
                'email' => 'info@parslab.com',
                'contact_person' => 'دکتر احمد رضایی',
                'is_active' => true,
                'notes' => 'آزمایشگاه معتبر با تجهیزات مدرن',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'آزمایشگاه دندانسازی آریا',
                'address' => 'مشهد، خیابان امام رضا، پلاک ۴۵۶',
                'phone' => '051-33445566',
                'email' => 'contact@arialab.ir',
                'contact_person' => 'مهندس محمد کریمی',
                'is_active' => true,
                'notes' => 'تخصص در ساخت پروتزهای دندانی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'آزمایشگاه دیجیتال سینا',
                'address' => 'اصفهان، میدان نقش جهان، مجتمع تجاری',
                'phone' => '031-22334455',
                'email' => 'orders@sinalab.net',
                'contact_person' => 'دکتر فاطمه احمدی',
                'is_active' => true,
                'notes' => 'خدمات دندانپزشکی دیجیتال و کامپیوتری',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($laboratories as $lab) {
            DB::table('laboratories')->insert($lab);
        }
    }
}