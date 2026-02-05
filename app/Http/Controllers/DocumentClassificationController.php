<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DocumentClassificationController extends Controller
{
    /**
     * Halaman awal
     */
    public function index()
    {
        return view('klasifikasi.index', [
            'hasil'  => null,
            'detail' => null,
            'header' => null,
        ]);
    }

    /**
     * Proses klasifikasi
     */
    public function process(Request $request)
    {
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls',
        ]);

        $rows  = Excel::toArray([], $request->file('excel'));
        $sheet = $rows[0] ?? [];

        if (empty($sheet)) {
            return view('klasifikasi.index', [
                'hasil'  => [],
                'detail' => [],
                'header' => [],
            ]);
        }

        /**
         * HEADER MANUAL (karena Excel DID tidak punya header formal)
         */
        $headerRow = [
            'Kode / Formula',
            'Judul Dokumen',
            'Nomor Dokumen',
            'Status',
            'Tanggal',
            'Keterangan',
        ];

        $hasil  = []; // jumlah per kode
        $detail = []; // data detail per kode (sudah diparsing)

        /**
         * Loop semua baris Excel
         */
        foreach ($sheet as $row) {

            // parsing 1 baris Excel → field terstruktur
            $parsed = $this->parseRow($row);

            // kalau tidak ketemu nomor dokumen, skip
            if ($parsed['nomor'] === '') {
                continue;
            }

            // ambil kode dari nomor dokumen (contoh: PIM-BAN-PR-001 → BAN)
            $parts = explode('-', strtoupper($parsed['nomor']));
            if (count($parts) < 2) {
                continue;
            }

            $kode = $parts[1];

            if (!preg_match('/^[A-Z]{2,5}$/', $kode)) {
                continue;
            }

            // hitung jumlah per kode
            $hasil[$kode] = ($hasil[$kode] ?? 0) + 1;

            // simpan detail baris
            $detail[$kode][] = $parsed;
        }

        return view('klasifikasi.index', [
            'hasil'  => $hasil,
            'detail' => $detail,
            'header' => $headerRow,
        ]);
    }

    /**
     * ===============================
     * PARSER BARIS EXCEL (KUNCI UTAMA)
     * ===============================
     */
    private function parseRow(array $row): array
    {
        $result = [
            'formula' => '',
            'judul'   => '',
            'nomor'   => '',
            'status'  => '',
            'tanggal' => '',
            'ket'     => '',
        ];

        foreach ($row as $cell) {
            if (!is_string($cell)) {
                continue;
            }

            $cell = trim($cell);
            if ($cell === '') {
                continue;
            }

            // FORMULA (misal: =D804+1)
            if (str_starts_with($cell, '=')) {
                $result['formula'] = $cell;
                continue;
            }

            // NOMOR DOKUMEN (misal: PIM-BAN-PR-003)
            if (preg_match('/PIM-[A-Z]{2,5}-[A-Z]{2,5}-\d+/i', $cell)) {
                $result['nomor'] = $cell;
                continue;
            }

            // STATUS
            if (in_array(strtoupper($cell), ['SESUAI PORTAL', 'TIDAK SESUAI'])) {
                $result['status'] = $cell;
                continue;
            }

            // TANGGAL
            if (preg_match('/\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}/', $cell)) {
                $result['tanggal'] = $cell;
                continue;
            }

            // JUDUL (teks panjang, bukan formula)
            if (strlen($cell) > 10 && $result['judul'] === '') {
                $result['judul'] = $cell;
                continue;
            }

            // KETERANGAN (fallback terakhir)
            if ($result['ket'] === '') {
                $result['ket'] = $cell;
            }
        }

        return $result;
    }
}
