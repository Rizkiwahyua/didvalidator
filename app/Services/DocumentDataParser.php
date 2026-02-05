<?php

namespace App\Services;

class DocumentDataParser
{
    public static function parse($text)
    {
        $result = [
            'nomor'   => null,
            'tanggal' => null,
            'revisi'  => null,
            'judul'   => null,
        ];

        // NOMOR DOKUMEN
        if (preg_match('/NOMOR\s*[:\-]?\s*([A-Z0-9\-\/]+)/i', $text, $match)) {
            $result['nomor'] = trim($match[1]);
        }

        // TANGGAL
        if (preg_match('/Tanggal\s*[:\-]?\s*([0-9]{1,2}\s+[A-Za-z]+\s+[0-9]{4})/i', $text, $match)) {
            $result['tanggal'] = trim($match[1]);
        }

        // REVISI
        if (preg_match('/Revisi\s*[:\-]?\s*([0-9]+)/i', $text, $match)) {
            $result['revisi'] = trim($match[1]);
        }

        // JUDUL (ambil baris kapital panjang)
        if (preg_match('/DOKUMEN\s+SISTEM\s+MANAJEMEN\s*\(DSM\)/i', $text, $match)) {
            $result['judul'] = 'DOKUMEN SISTEM MANAJEMEN (DSM)';
        }

        return $result;
    }
}
