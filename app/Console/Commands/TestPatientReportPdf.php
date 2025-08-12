<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PersianPdfService;
use Illuminate\Support\Facades\App;

class TestPatientReportPdf extends Command
{
    protected $signature = 'test:patient-report-pdf';
    protected $description = 'Test Patient Report PDF generation with Persian translations';

    public function handle()
    {
        $this->info('Testing Patient Report PDF generation...');
        $this->info('=========================================');

        // Set locale to Persian
        App::setLocale('fa');

        try {
            // Mock patient data similar to the actual structure
            $mockData = [
                'patient' => (object) [
                    'patient_code' => 'P-FA-2024-123',
                    'full_name' => 'علی رضا',
                    'surname' => 'احمدی',
                    'age' => 28,
                    'sex' => 'مرد',
                    'phone' => '۰۹۱۲۳۴۵۶۷۸۹',
                    'blood_type' => 'A+',
                    'address' => 'کابل، ناحیه اول، کوچه سوم، پلاک ۲۵',
                    'created_at' => now()->subYear(),
                    'appointments' => collect([
                        (object) ['appointment_date' => now()->subDays(15)],
                        (object) ['appointment_date' => now()->subDays(30)],
                    ]),
                    'treatementPlans' => collect([
                        (object) ['id' => 1, 'description' => 'طرح درمان اول'],
                        (object) ['id' => 2, 'description' => 'طرح درمان دوم'],
                    ]),
                    'medicalHistories' => collect([
                        (object) [
                            'condition' => 'التهاب لثه',
                            'diagnosis_date' => now()->subMonths(6),
                            'status' => 'resolved',
                            'notes' => 'درمان شد و حالت طبیعی برگشت'
                        ],
                        (object) [
                            'condition' => 'پوسیدگی دندان',
                            'diagnosis_date' => now()->subMonths(3),
                            'status' => 'active',
                            'notes' => 'نیاز به عصب کشی'
                        ]
                    ])
                ],
                'lastTreatment' => (object) [
                    'description' => 'درمان کامل دندان‌های عقب',
                    'start_date' => now()->subDays(60),
                    'end_date' => now()->subDays(30),
                    'doctor' => (object) [
                        'name' => 'دکتر فاطمه رضایی'
                    ],
                    'treatement_plan_items' => collect([
                        (object) [
                            'service' => (object) ['name' => 'عصب کشی'],
                            'is_general_service' => false,
                            'quadrant' => 'III',
                            'tooth_number' => '6',
                            'services_price' => 25000
                        ],
                        (object) [
                            'service' => (object) ['name' => 'پر کردن دندان'],
                            'is_general_service' => false,
                            'quadrant' => 'IV',
                            'tooth_number' => '7',
                            'services_price' => 12000
                        ],
                        (object) [
                            'service' => (object) ['name' => 'جرم گیری'],
                            'is_general_service' => true,
                            'quadrant' => null,
                            'tooth_number' => null,
                            'services_price' => 8000
                        ]
                    ])
                ]
            ];

            $path = storage_path('test-patient-report-persian.pdf');
            PersianPdfService::save('livewire.patient-report', $mockData, $path);

            if (file_exists($path)) {
                $size = round(filesize($path) / 1024, 2);
                $this->info("✅ Patient Report PDF generated successfully!");
                $this->info("📄 File saved at: {$path}");
                $this->info("📊 File size: {$size} KB");
                
                // Test key translations
                $this->info('');
                $this->info('Testing key translations:');
                $this->info('========================');
                
                $translations = [
                    'patient.full_name' => __('patient.full_name'),
                    'messages.age' => __('messages.age'),
                    'messages.years old' => __('messages.years old'),
                    'messages.Not specified' => __('messages.Not specified'),
                    'messages.Status' => __('messages.Status'),
                    'messages.Completed' => __('messages.Completed'),
                    'messages.Total Treatment Cost' => __('messages.Total Treatment Cost'),
                    'messages.Report Summary' => __('messages.Report Summary'),
                ];
                
                foreach ($translations as $key => $value) {
                    if ($key !== $value) {
                        $this->info("✅ {$key} → {$value}");
                    } else {
                        $this->warn("⚠️  {$key} → NOT TRANSLATED");
                    }
                }
                
            } else {
                $this->error("❌ PDF file was not created!");
            }

        } catch (\Exception $e) {
            $this->error("❌ Error generating PDF: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
        }
    }
}