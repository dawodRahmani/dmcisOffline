<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PersianPdfService;

class TestPersianPdf extends Command
{
    protected $signature = 'test:persian-pdf';
    protected $description = 'Test Persian PDF generation';

    public function handle()
    {
        $this->info('Testing Persian PDF generation...');

        try {
            // Test data
            $data = [
                'patient_name' => 'محمد',
                'patient_family' => 'احمدی',
                'birth_date' => '۱۳۷۵/۰۳/۲۰',
                'phone' => '0912-345-6789',
                'address' => 'تهران، خیابان انقلاب، کوچه شهیدی، پلاک ۱۵',
                'issue_date' => '۱۴۰۳/۰۸/۱۲',
                'file_number' => '98765',
                'doctor_name' => 'دکتر سارا رضایی',
                'clinic_name' => 'کلینیک دندانپزشکی سلامت',
                'clinic_address' => 'تهران، میدان ولیعصر، برج پزشکان، طبقه ۵',
                'clinic_phone' => '021-8888-9999'
            ];

            // Generate PDF and save to storage for testing
            $pdfPath = storage_path('test-persian.pdf');
            PersianPdfService::save('pdf.persian-test', $data, $pdfPath);

            if (file_exists($pdfPath)) {
                $this->info("✅ Persian PDF generated successfully!");
                $this->info("📄 File saved at: {$pdfPath}");
                $this->info("📊 File size: " . round(filesize($pdfPath) / 1024, 2) . " KB");
            } else {
                $this->error("❌ PDF file was not created!");
            }

        } catch (\Exception $e) {
            $this->error("❌ Error generating PDF: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
        }
    }
}