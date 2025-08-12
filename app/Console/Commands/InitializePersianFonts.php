<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Dompdf\Dompdf;
use Dompdf\Options;
use Dompdf\FontMetrics;

class InitializePersianFonts extends Command
{
    protected $signature = 'pdf:init-persian-fonts';
    
    protected $description = 'Initialize Persian fonts for DomPDF';

    public function handle()
    {
        $this->info('Initializing Persian fonts for DomPDF...');

        try {
            // Initialize DomPDF with options
            $options = new Options();
            $options->set('fontDir', storage_path('fonts'));
            $options->set('fontCache', storage_path('fonts'));
            $options->set('isUnicode', true);
            $options->set('enableUnicode', true);
            $options->set('defaultFont', 'vazirmatn');
            $options->set('enable_font_subsetting', false);

            $dompdf = new Dompdf($options);
            $fontMetrics = $dompdf->getFontMetrics();

            // Font paths
            $regularFont = storage_path('fonts/Vazirmatn-Regular.ttf');
            $boldFont = storage_path('fonts/Vazirmatn-Bold.ttf');

            // Load regular font
            if (file_exists($regularFont)) {
                $fontMetrics->registerFont(
                    ['family' => 'vazirmatn', 'style' => 'normal', 'weight' => 'normal'],
                    $regularFont
                );
                $this->info('✓ Vazirmatn Regular font registered successfully');
            } else {
                $this->error('✗ Regular font file not found: ' . $regularFont);
                return 1;
            }

            // Load bold font
            if (file_exists($boldFont)) {
                $fontMetrics->registerFont(
                    ['family' => 'vazirmatn', 'style' => 'normal', 'weight' => 'bold'],
                    $boldFont
                );
                $this->info('✓ Vazirmatn Bold font registered successfully');
            } else {
                $this->error('✗ Bold font file not found: ' . $boldFont);
            }

            // Test Persian text rendering
            $this->info('Testing Persian text rendering...');

            $testHtml = '<!DOCTYPE html>
            <html dir="rtl" lang="fa">
            <head>
                <meta charset="UTF-8">
                <style>
                    body {
                        font-family: "vazirmatn", sans-serif;
                        direction: rtl;
                        unicode-bidi: bidi-override;
                        text-align: right;
                    }
                </style>
            </head>
            <body>
                <h1>تست متن فارسی</h1>
                <p>این یک متن آزمایشی به زبان فارسی است.</p>
            </body>
            </html>';

            $dompdf->loadHtml($testHtml);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Save test PDF
            $output = $dompdf->output();
            $testPdfPath = storage_path('test-persian.pdf');
            file_put_contents($testPdfPath, $output);

            $this->info('✓ Test PDF generated successfully: ' . $testPdfPath);
            $this->info('Persian fonts have been initialized successfully!');
            
            return 0;

        } catch (\Exception $e) {
            $this->error('Error initializing Persian fonts: ' . $e->getMessage());
            return 1;
        }
    }
}