<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PersianPdfService;

class PersianPdfController extends Controller
{
    /**
     * Example usage in a controller method
     */
    public function generatePatientReport($patientId)
    {
        // Your data from database or other sources
        $data = [
            'patient_name' => 'فاطمه',
            'patient_family' => 'موسوی',
            'birth_date' => '۱۳۶۸/۱۲/۰۵',
            'phone' => '0912-123-4567',
            'address' => 'تهران، خیابان آزادی، کوچه شریفی، پلاک ۲۵',
            'issue_date' => '۱۴۰۳/۰۸/۱۲',
            'file_number' => $patientId,
            'doctor_name' => 'دکتر محمد احمدی',
            'clinic_name' => 'کلینیک دندانپزشکی سلامت',
            'clinic_address' => 'تهران، میدان ولیعصر، ساختمان پزشکان، طبقه ۳',
            'clinic_phone' => '021-2222-3333'
        ];

        // Generate and download PDF
        return PersianPdfService::streamDownload(
            'pdf.persian-test',
            $data,
            'patient-report-' . $patientId . '.pdf',
            'A4',
            'P'
        );
    }

    /**
     * Generate and display PDF inline in browser
     */
    public function showPatientReport($patientId)
    {
        $data = [
            // ... your data
        ];

        return PersianPdfService::inline(
            'pdf.persian-test',
            $data,
            'patient-report-' . $patientId . '.pdf'
        );
    }

    /**
     * Save PDF to storage for later use
     */
    public function savePatientReport($patientId)
    {
        $data = [
            // ... your data
        ];

        $filename = 'patient-reports/report-' . $patientId . '-' . date('Y-m-d') . '.pdf';
        $path = storage_path('app/' . $filename);
        
        PersianPdfService::save('pdf.persian-test', $data, $path);

        return response()->json([
            'success' => true,
            'message' => 'PDF saved successfully',
            'path' => $filename
        ]);
    }
}