<?php

namespace App\Services;

use Mpdf\Mpdf;
use Mpdf\MpdfException;

class PersianPdfService
{
    /**
     * Generate PDF with Persian text support using mPDF
     */
    public static function generatePdf($view, $data = [], $paperSize = 'A4', $orientation = 'P')
    {
        try {
            // Configure mPDF for Persian text
            $config = [
                'mode' => 'utf-8',
                'format' => $paperSize,
                'orientation' => $orientation,
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 16,
                'margin_bottom' => 16,
                'margin_header' => 9,
                'margin_footer' => 9,
                'default_font_size' => 12,
                'autoScriptToLang' => true,
                'autoLangToFont' => true,
                'autoArabic' => true,
            ];

            $mpdf = new Mpdf($config);
            
            // Configure RTL settings  
            $mpdf->SetDirectionality('rtl');
            
            // Generate HTML from view
            $html = view($view, $data)->render();
            
            // Add CSS for better Persian text rendering
            $css = '
            <style>
                body {
                    font-family: "Arial", sans-serif;
                    direction: rtl;
                    text-align: right;
                    unicode-bidi: embed;
                }
                .persian-text {
                    font-family: "Arial", sans-serif;
                    direction: rtl;
                    text-align: right;
                }
                .ltr {
                    direction: ltr;
                    text-align: left;
                }
                table {
                    direction: rtl;
                    text-align: right;
                }
                .number {
                    direction: ltr;
                    display: inline-block;
                }
            </style>
            ';
            
            $fullHtml = $css . $html;
            
            // Write HTML to PDF
            $mpdf->WriteHTML($fullHtml);
            
            return $mpdf;
            
        } catch (MpdfException $e) {
            throw new \Exception('PDF Generation Error: ' . $e->getMessage());
        }
    }

    /**
     * Stream download PDF
     */
    public static function streamDownload($view, $data, $filename, $paperSize = 'A4', $orientation = 'P')
    {
        $mpdf = self::generatePdf($view, $data, $paperSize, $orientation);
        
        return response()->streamDownload(function () use ($mpdf) {
            echo $mpdf->Output('', 'S');
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Display PDF inline in browser
     */
    public static function inline($view, $data, $filename, $paperSize = 'A4', $orientation = 'P')
    {
        $mpdf = self::generatePdf($view, $data, $paperSize, $orientation);
        
        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }

    /**
     * Save PDF to file
     */
    public static function save($view, $data, $path, $paperSize = 'A4', $orientation = 'P')
    {
        $mpdf = self::generatePdf($view, $data, $paperSize, $orientation);
        $mpdf->Output($path, 'F');
        
        return $path;
    }

    /**
     * Get PDF output as string
     */
    public static function output($view, $data, $paperSize = 'A4', $orientation = 'P')
    {
        $mpdf = self::generatePdf($view, $data, $paperSize, $orientation);
        return $mpdf->Output('', 'S');
    }
}