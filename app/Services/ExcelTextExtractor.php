<?php

namespace App\Services;

use Maatwebsite\Excel\Facades\Excel;

class ExcelTextExtractor
{
    public static function extract($uploadedFile)
    {
        $text = '';

        // LANGSUNG pakai file upload
        $sheets = Excel::toArray([], $uploadedFile);

        foreach ($sheets as $sheet) {
            foreach ($sheet as $row) {
                foreach ($row as $cell) {
                    if (!empty($cell)) {
                        $text .= ' ' . $cell;
                    }
                }
            }
        }

        return trim($text);
    }
}
