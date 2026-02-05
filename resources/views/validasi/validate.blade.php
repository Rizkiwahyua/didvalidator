<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Hasil Validasi Dokumen
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto">

            {{-- STATUS UTAMA --}}
            <div class="mb-6">
                @if ($status === 'COCOK')
                    <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-lg text-center">
                        <h3 class="text-xl font-bold">✅ DOKUMEN COCOK</h3>
                        <p class="text-sm mt-1">Data input sesuai dengan data Excel DID</p>
                    </div>
                @else
                    <div class="bg-red-100 border border-red-300 text-red-800 px-6 py-4 rounded-lg text-center">
                        <h3 class="text-xl font-bold">❌ DOKUMEN TIDAK COCOK</h3>
                        <p class="text-sm mt-1">Terdapat perbedaan data</p>
                    </div>
                @endif
            </div>

            {{-- DETAIL --}}
            <div class="bg-white p-6 rounded-xl shadow border border-gray-200">

                <table class="w-full border-collapse">
                    <tbody class="text-sm">

                        {{-- NOMOR --}}
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-600 w-1/3">
                                Nomor Dokumen
                            </td>
                            <td class="py-3">
                                {{ $nomor_input }}
                            </td>
                        </tr>

                        {{-- JUDUL --}}
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-600">
                                Judul (Input)
                            </td>
                            <td class="py-3">
                                {{ $judul_input }}
                            </td>
                        </tr>

                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-600">
                                Judul (Excel)
                            </td>
                            <td class="py-3 text-gray-700">
                                {{ $excel_judul }}
                            </td>
                        </tr>

                        {{-- TANGGAL --}}
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-600">
                                Tanggal (Input)
                            </td>
                            <td class="py-3">
                                {{ $tanggal_input }}
                            </td>
                        </tr>

                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-600">
                                Tanggal (Excel)
                            </td>
                            <td class="py-3">
                                {{ $tanggal_excel ?? '-' }}
                            </td>
                        </tr>

                        {{-- REVISI --}}
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-600">
                                Revisi (Input)
                            </td>
                            <td class="py-3">
                                {{ $revisi_input }}
                            </td>
                        </tr>

                        <tr>
                            <td class="py-3 font-semibold text-gray-600">
                                Revisi (Excel)
                            </td>
                            <td class="py-3">
                                {{ $revisi_excel }}
                            </td>
                        </tr>

                    </tbody>
                </table>

                {{-- STATUS AKHIR --}}
                <div class="mt-6 text-center">
                    @if ($status === 'COCOK')
                        <span class="inline-block bg-green-600 text-white px-6 py-2 rounded-full font-semibold">
                            ✔ STATUS: COCOK
                        </span>
                    @else
                        <span class="inline-block bg-red-600 text-white px-6 py-2 rounded-full font-semibold">
                            ✖ STATUS: TIDAK COCOK
                        </span>
                    @endif
                </div>
{{-- ACTION --}}
<div class="mt-8 text-center space-y-3">
    <a href="{{ route('validasi.index') }}"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
        Validasi Dokumen Lain
    </a>

    <p class="text-xs text-gray-500">
        *Silakan upload ulang file Excel untuk proses berikutnya
    </p>
</div>

            </div>
        </div>
    </div>
</x-app-layout>
