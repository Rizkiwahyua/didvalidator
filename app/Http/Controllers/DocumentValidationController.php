<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DocumentValidationController extends Controller
{
    public function index()
    {
        return view('validasi.index');
    }

    public function validateDocument(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1️⃣ VALIDASI DASAR
        |--------------------------------------------------------------------------
        */
        $request->validate([
            'excel'         => 'required|file|mimes:xlsx,xls',
            'mode'          => 'required|in:lookup,validate',
            'nomor_dokumen' => 'required|string',
        ]);

        $mode = $request->mode;

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ NORMALISASI INPUT USER
        |--------------------------------------------------------------------------
        */
        $nomorInput = $this->normalizeText($request->nomor_dokumen);
        $judulInput = $this->normalizeText($request->judul_dokumen ?? '');

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ BACA EXCEL
        |--------------------------------------------------------------------------
        */
        $rows  = Excel::toArray([], $request->file('excel'));
        $sheet = $rows[0] ?? [];

        /*
        |--------------------------------------------------------------------------
        | 4️⃣ CARI INDEX KOLOM "REVISI" DARI HEADER
        |--------------------------------------------------------------------------
        */
        $headerRow = $sheet[0] ?? [];
        $revisiStartIndex = null;

        foreach ($headerRow as $index => $cell) {
            if ($this->normalizeText($cell) === 'REVISI') {
                $revisiStartIndex = $index;
                break;
            }
        }

        if ($revisiStartIndex === null) {
            $revisiStartIndex = count($headerRow);
        }

        /*
        |--------------------------------------------------------------------------
        | 5️⃣ CARI BARIS BERDASARKAN NOMOR DOKUMEN
        |--------------------------------------------------------------------------
        */
        $matchedRow = null;

        foreach ($sheet as $row) {
            $rowText = $this->normalizeText(
                implode(' ', array_filter($row))
            );

            if (str_contains($rowText, $nomorInput)) {
                $matchedRow = $row;
                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 6️⃣ MODE LOOKUP
        |--------------------------------------------------------------------------
        */
        if ($mode === 'lookup') {
            return view('validasi.lookup', [
                'nomor_input' => $nomorInput,
                'row'         => $matchedRow,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 7️⃣ MODE VALIDASI (INPUT LENGKAP)
        |--------------------------------------------------------------------------
        */
        $request->validate([
            'judul_dokumen' => 'required|string',
            'tanggal_input' => 'required|date',
            'revisi_input'  => 'required|string',
        ]);

        if (!$matchedRow) {
            return view('validasi.validate', [
                'nomor_input' => $nomorInput,
                'judul_input' => $judulInput,
                'excel_judul' => null,
                'status'      => 'TIDAK DITEMUKAN',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 8️⃣ GABUNGKAN 1 BARIS EXCEL (UNTUK JUDUL & FALLBACK TANGGAL)
        |--------------------------------------------------------------------------
        */
        $rowTextRaw  = implode(' ', array_filter($matchedRow));
        $rowTextNorm = $this->normalizeText($rowTextRaw);

        /*
        |--------------------------------------------------------------------------
        | 9️⃣ HITUNG REVISI & TANGGAL DARI KOLOM REVISI
        |--------------------------------------------------------------------------
        */
        $revisiAktif  = '00';
        $tanggalAktif = null;

        for ($i = $revisiStartIndex + 1; $i < count($matchedRow); $i++) {
            if ($this->isDateCell($matchedRow[$i])) {
                $revisiAktif  = str_pad($i - ($revisiStartIndex + 1), 2, '0', STR_PAD_LEFT);
                $tanggalAktif = $matchedRow[$i];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 🔟 FALLBACK: AMBIL TANGGAL DARI TEKS JUDUL (JIKA KOLOM KOSONG)
        |--------------------------------------------------------------------------
        */
        // ===============================
        // FALLBACK: AMBIL TANGGAL TERAKHIR DARI TEKS JUDUL / BARIS
        // ===============================
        if ($tanggalAktif === null) {
            if (preg_match_all('/\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}/', $rowTextRaw, $matches)) {
                $tanggalAktif = end($matches[0]); // 🔥 AMBIL TANGGAL TERAKHIR
            }
        }
        // ===============================
        // SINKRONKAN REVISI JIKA TANGGAL DIAMBIL DARI JUDUL
        // ===============================
        if (isset($matches) && count($matches[0]) > 0) {
            $revisiAktif = str_pad(count($matches[0]) - 1, 2, '0', STR_PAD_LEFT);
        }


        /*
        |--------------------------------------------------------------------------
        | 1️⃣1️⃣ VALIDASI JUDUL
        |--------------------------------------------------------------------------
        */
        $judulCocok = ($judulInput !== '' && strlen($judulInput) >= 5)
            ? str_contains($rowTextNorm, $judulInput)
            : false;

        /*
        |--------------------------------------------------------------------------
        | 1️⃣2️⃣ VALIDASI TANGGAL & REVISI INPUT USER
        |--------------------------------------------------------------------------
        */
        $tanggalExcel = $tanggalAktif
            ? date('Y-m-d', strtotime(str_replace('/', '-', $tanggalAktif)))
            : null;

        $tanggalCocok = $tanggalExcel === $request->tanggal_input;
        $revisiCocok  = $revisiAktif === str_pad($request->revisi_input, 2, '0', STR_PAD_LEFT);

        $statusFinal = ($judulCocok && $tanggalCocok && $revisiCocok)
            ? 'COCOK'
            : 'TIDAK COCOK';

        /*
        |--------------------------------------------------------------------------
        | 1️⃣3️⃣ KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */
        return view('validasi.validate', [
            'nomor_input'   => $nomorInput,
            'judul_input'   => $judulInput,
            'excel_judul'   => $rowTextRaw,

            'tanggal_input' => $request->tanggal_input,
            'tanggal_excel' => $tanggalExcel,

            'revisi_input'  => str_pad($request->revisi_input, 2, '0', STR_PAD_LEFT),
            'revisi_excel'  => $revisiAktif,

            'status'        => $statusFinal,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 🔧 HELPER
    |--------------------------------------------------------------------------
    */
    private function normalizeText($text): string
    {
        if ($text === null) return '';

        $text = strtoupper((string) $text);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }

    private function isDateCell($value): bool
    {
        if (!$value) return false;

        if (is_numeric($value)) {
            return $value > 30000;
        }

        return preg_match('/\d{1,2}[\/\-]\d{1,2}[\/\-]\d{2,4}/', $value);
    }
}
