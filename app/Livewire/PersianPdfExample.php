<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\PersianPdfService;

class PersianPdfExample extends Component
{
    public $patient_name = 'علی';
    public $patient_family = 'احمدی';
    public $phone = '0912-345-6789';

    public function generatePdf()
    {
        try {
            $data = [
                'patient_name' => $this->patient_name,
                'patient_family' => $this->patient_family,
                'phone' => $this->phone,
                'birth_date' => '۱۳۷۲/۰۴/۱۵',
                'address' => 'تهران، خیابان شریعتی، پلاک ۱۰۰',
                'issue_date' => now()->format('Y/m/d'),
                'file_number' => rand(1000, 9999),
                'doctor_name' => 'دکتر زهرا رضایی',
                'clinic_name' => 'کلینیک دندانپزشکی نوین',
                'clinic_address' => 'تهران، میدان تجریش، ساختمان طبی',
                'clinic_phone' => '021-4444-5555'
            ];

            return PersianPdfService::streamDownload(
                'pdf.persian-test',
                $data,
                'persian-report-' . time() . '.pdf'
            );

        } catch (\Exception $e) {
            session()->flash('error', 'خطا در تولید PDF: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.persian-pdf-example');
    }
}