<?php

namespace App\Console\Commands;

use App\Services\PersianPdfService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

class TestPersianTranslations extends Command
{
    protected $signature = 'test:persian-translations';

    protected $description = 'Test Persian translations in PDF templates';

    public function handle()
    {
        $this->info('Testing Persian translations in PDF templates...');
        $this->info('================================================');

        // Set locale to Persian
        App::setLocale('fa');

        // Test key translations
        $testKeys = [
            'patient.name' => __('patient.name'),
            'patient.doctor' => __('patient.doctor'),
            'messages.age' => __('messages.age'),
            'messages.gender' => __('messages.gender'),
            'messages.phone' => __('messages.phone'),
            'messages.Patient Code' => __('messages.Patient Code'),
            'messages.Treatment Plan' => __('messages.Treatment Plan'),
            'lab.laboratory_information' => __('lab.laboratory_information'),
            'lab.order_information' => __('lab.order_information'),
            'expense.expense_report' => __('expense.expense_report'),
        ];

        $this->info('Translation Test Results:');
        $this->info('========================');

        $untranslatedCount = 0;
        foreach ($testKeys as $key => $translation) {
            if ($key === $translation) {
                $this->error("❌ MISSING: {$key}");
                $untranslatedCount++;
            } else {
                $this->info("✅ OK: {$key} → {$translation}");
            }
        }

        $this->info('');
        if ($untranslatedCount === 0) {
            $this->info('🎉 All translations are working correctly!');
        } else {
            $this->warn("⚠️  Found {$untranslatedCount} missing translations");
        }

        // Test PDF generation with Persian locale
        $this->info('');
        $this->info('Testing PDF generation with Persian translations...');
        $this->info('===================================================');

        try {
            $mockData = [
                'payment' => (object) [
                    'id' => 9001,
                    'total_amount' => 180000,
                    'paid_amount' => 90000,
                    'remaining_amount' => 90000,
                    'created_at' => now(),
                    'notes' => 'نسخه تست با ترجمه‌های فارسی',
                    'treatmentPlan' => (object) [
                        'description' => 'طرح درمان کامل دندانپزشکی',
                        'patient' => (object) [
                            'full_name' => 'احمد محمدی',
                            'surname' => 'رضایی',
                            'patient_code' => 'P-FA-2024-001',
                            'phone' => '۰۹۱۲۳۴۵۶۷۸۹',
                        ],
                    ],
                    'paymentItems' => collect([
                        (object) [
                            'amount' => 45000,
                            'payment_method' => 'نقدی',
                            'reference_number' => 'REF-FA-001',
                            'created_at' => now()->subDays(5),
                        ],
                        (object) [
                            'amount' => 45000,
                            'payment_method' => 'کارت بانکی',
                            'reference_number' => 'REF-FA-002',
                            'created_at' => now()->subDays(2),
                        ],
                    ]),
                ],
            ];

            $path = storage_path('test-translations-invoice.pdf');
            PersianPdfService::save('livewire.payment-invoice', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                $this->info("✅ PDF with translations generated successfully ({$size} KB)");
            } else {
                $this->error('❌ PDF generation failed');
            }

        } catch (\Exception $e) {
            $this->error('❌ Error generating PDF: '.$e->getMessage());
        }

        $this->info('');
        $this->info('Translation test completed!');
    }
}
