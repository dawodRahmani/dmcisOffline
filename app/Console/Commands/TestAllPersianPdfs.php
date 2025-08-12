<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PersianPdfService;
use App\Models\Laboratory;
use App\Models\LabOrder;
use App\Models\LabPayment;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Prescription;
use App\Models\User;

class TestAllPersianPdfs extends Command
{
    protected $signature = 'test:all-persian-pdfs';
    protected $description = 'Test all 8 Persian PDF generations';

    public function handle()
    {
        $this->info('Testing all Persian PDF generations...');
        $this->info('========================================');

        $results = [];

        // Test 1 & 2: Lab Payment PDFs
        $results['Lab Payment Invoice'] = $this->testLabPaymentInvoice();
        $results['Lab Payment Report'] = $this->testLabPaymentReport();

        // Test 3: Expense Report
        $results['Expense Report'] = $this->testExpenseReport();

        // Test 4 & 5: Patient Payment PDFs  
        $results['Patient Payment Invoice'] = $this->testPatientPaymentInvoice();
        $results['Thermal Invoice'] = $this->testThermalInvoice();

        // Test 6 & 7: Prescription PDFs
        $results['Prescription PDF'] = $this->testPrescriptionPdf();

        $this->info('');
        $this->info('Test Results Summary:');
        $this->info('=====================');
        
        foreach ($results as $test => $result) {
            if ($result['success']) {
                $this->info("✅ {$test}: {$result['message']}");
            } else {
                $this->error("❌ {$test}: {$result['message']}");
            }
        }
    }

    private function testLabPaymentInvoice()
    {
        try {
            $mockData = [
                'payment' => (object) [
                    'id' => 1001,
                    'amount' => 25000,
                    'payment_date' => now(),
                    'notes' => 'پرداخت آزمایش خون',
                    'laboratory' => (object) [
                        'name' => 'آزمایشگاه طبی سلامت'
                    ],
                    'order' => (object) [
                        'order_number' => 'LAB-2024-001',
                        'total_amount' => 50000,
                        'paid_amount' => 25000,
                        'balance_due' => 25000,
                        'patient' => (object) [
                            'full_name' => 'علی احمدی'
                        ]
                    ]
                ]
            ];

            $path = storage_path('test-lab-payment-invoice.pdf');
            PersianPdfService::save('livewire.lab-payment-invoice', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                return ['success' => true, 'message' => "Generated successfully ({$size} KB)"];
            }
            return ['success' => false, 'message' => 'PDF file not created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function testLabPaymentReport()
    {
        try {
            $mockData = [
                'order' => (object) [
                    'id' => 1001,
                    'order_number' => 'LAB-2024-001',
                    'total_amount' => 50000,
                    'paid_amount' => 25000,
                    'balance_due' => 25000,
                    'created_at' => now(),
                    'patient' => (object) [
                        'full_name' => 'فاطمه موسوی'
                    ],
                    'laboratory' => (object) [
                        'name' => 'آزمایشگاه تشخیص طبی'
                    ],
                    'payments' => collect([
                        (object) [
                            'payment_date' => now()->subDays(5),
                            'amount' => 15000,
                            'payment_method' => 'نقدی'
                        ],
                        (object) [
                            'payment_date' => now()->subDays(2),
                            'amount' => 10000,
                            'payment_method' => 'کارت بانکی'
                        ]
                    ])
                ]
            ];

            $path = storage_path('test-lab-payment-report.pdf');
            PersianPdfService::save('livewire.lab-payment-report', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                return ['success' => true, 'message' => "Generated successfully ({$size} KB)"];
            }
            return ['success' => false, 'message' => 'PDF file not created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function testExpenseReport()
    {
        try {
            $mockData = [
                'expenses' => collect([
                    (object) [
                        'title' => 'خرید تجهیزات دندانپزشکی',
                        'description' => 'خرید دریل و کامپوزیت',
                        'amount' => 150000,
                        'expense_date' => now()->subDays(3),
                        'payment_method' => 'نقدی',
                        'status' => 'approved'
                    ],
                    (object) [
                        'title' => 'هزینه اجاره ماهانه',
                        'description' => 'اجاره مطب و کلینیک',
                        'amount' => 80000,
                        'expense_date' => now()->subDays(1),
                        'payment_method' => 'انتقال بانکی',
                        'status' => 'pending'
                    ]
                ]),
                'type' => 'general',
                'dateFrom' => '۱۴۰۳/۰۸/۰۱',
                'dateTo' => '۱۴۰۳/۰۸/۱۲',
                'calendar_type' => 'shamsi'
            ];

            $path = storage_path('test-expense-report.pdf');
            PersianPdfService::save('livewire.expense-report', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                return ['success' => true, 'message' => "Generated successfully ({$size} KB)"];
            }
            return ['success' => false, 'message' => 'PDF file not created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function testPatientPaymentInvoice()
    {
        try {
            $mockData = [
                'payment' => (object) [
                    'id' => 2001,
                    'total_amount' => 120000,
                    'paid_amount' => 50000,
                    'remaining_amount' => 70000,
                    'created_at' => now(),
                    'notes' => 'پرداخت بخشی برای درمان ریشه',
                    'treatmentPlan' => (object) [
                        'description' => 'عصب کشی و روکش دندان',
                        'patient' => (object) [
                            'full_name' => 'محمد رضایی',
                            'surname' => 'احمدی',
                            'patient_code' => 'P-2024-001',
                            'phone' => '۰۹۱۲۳۴۵۶۷۸۹'
                        ]
                    ],
                    'paymentItems' => collect([
                        (object) [
                            'amount' => 30000,
                            'payment_method' => 'نقدی',
                            'reference_number' => 'REF-001',
                            'created_at' => now()->subDays(10)
                        ],
                        (object) [
                            'amount' => 20000,
                            'payment_method' => 'کارت بانکی',
                            'reference_number' => 'REF-002',
                            'created_at' => now()->subDays(5)
                        ]
                    ])
                ]
            ];

            $path = storage_path('test-patient-payment-invoice.pdf');
            PersianPdfService::save('livewire.payment-invoice', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                return ['success' => true, 'message' => "Generated successfully ({$size} KB)"];
            }
            return ['success' => false, 'message' => 'PDF file not created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function testThermalInvoice()
    {
        try {
            $mockData = [
                'payment' => (object) [
                    'id' => 2002,
                    'total_amount' => 85000,
                    'paid_amount' => 85000,
                    'remaining_amount' => 0,
                    'created_at' => now(),
                    'treatmentPlan' => (object) [
                        'patient' => (object) [
                            'full_name' => 'زهرا کریمی',
                            'patient_code' => 'P-2024-002'
                        ]
                    ]
                ]
            ];

            $path = storage_path('test-thermal-invoice.pdf');
            PersianPdfService::save('livewire.thermal-invoice-simple', $mockData, $path, 'A4');

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                return ['success' => true, 'message' => "Generated successfully ({$size} KB)"];
            }
            return ['success' => false, 'message' => 'PDF file not created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function testPrescriptionPdf()
    {
        try {
            $mockData = [
                'prescription' => (object) [
                    'id' => 3001,
                    'date' => now(),
                    'instructions' => 'بیمار باید داروها را در زمان مقرر مصرف نماید',
                    'diagnosis' => 'التهاب لثه و پوسیدگی دندان',
                    'patient' => (object) [
                        'full_name' => 'حسن رحمانی',
                        'surname' => 'موسوی',
                        'patient_code' => 'P-2024-003',
                        'phone' => '۰۹۱۵۵۵۵۵۵۵۵',
                        'age' => 35,
                        'sex' => 'مرد'
                    ],
                    'doctor' => (object) [
                        'name' => 'دکتر سارا احمدی'
                    ],
                    'items' => collect([
                        (object) [
                            'medicine_name' => 'ایبوپروفن ۴۰۰ میلی‌گرم',
                            'dosage' => '۱ عدد',
                            'frequency' => '۳ بار در روز',
                            'duration' => '۵ روز',
                            'note' => 'بعد از غذا مصرف شود'
                        ],
                        (object) [
                            'medicine_name' => 'آموکسی‌سیلین ۵۰۰ میلی‌گرم',
                            'dosage' => '۱ کپسول',
                            'frequency' => '۳ بار در روز',
                            'duration' => '۷ روز',
                            'note' => 'حتماً دوره کامل مصرف شود'
                        ],
                        (object) [
                            'medicine_name' => 'دهان‌شویه کلرهگزیدین',
                            'dosage' => '۱۰ میلی‌لیتر',
                            'frequency' => '۲ بار در روز',
                            'duration' => '۱۰ روز',
                            'note' => 'بعد از مسواک زدن استفاده شود'
                        ]
                    ])
                ]
            ];

            $path = storage_path('test-prescription.pdf');
            PersianPdfService::save('livewire.prescription-pdf', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                return ['success' => true, 'message' => "Generated successfully ({$size} KB)"];
            }
            return ['success' => false, 'message' => 'PDF file not created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}