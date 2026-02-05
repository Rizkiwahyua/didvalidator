<?php

namespace App\Services;

class PdfOcrService
{
    public static function extractText($uploadedPdf)
    {
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        // Simpan PDF
        $pdfName = uniqid() . '.pdf';
        $pdfPath = $tempDir . DIRECTORY_SEPARATOR . $pdfName;
        $uploadedPdf->move($tempDir, $pdfName);

        // Convert PDF → PNG (halaman 1)
        $imageBase = $tempDir . DIRECTORY_SEPARATOR . uniqid();
        $pdftoppm = '"C:\poppler-25.12.0\Library\bin\pdftoppm.exe"';

        $cmdConvert = $pdftoppm . " -png \"$pdfPath\" \"$imageBase\"";
        shell_exec($cmdConvert);

        $imagePath = $imageBase . '-1.png';
        if (!file_exists($imagePath)) {
            return '';
        }

        // OCR IMAGE → TEXT
        $tesseract = '"C:\Program Files\Tesseract-OCR\tesseract.exe"';
        $outputBase = $tempDir . DIRECTORY_SEPARATOR . uniqid();

        $cmdOcr = $tesseract . " \"$imagePath\" \"$outputBase\" -l eng+ind --psm 6";
        shell_exec($cmdOcr);

        $txtFile = $outputBase . '.txt';
        return file_exists($txtFile)
            ? trim(file_get_contents($txtFile))
            : '';
    }
}
