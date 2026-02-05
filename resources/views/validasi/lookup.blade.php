<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Hasil Pencarian Dokumen
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto">

            {{-- STATUS --}}
            <div class="mb-6">
                @if ($row)
                    <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-lg text-center">
                        <h3 class="text-lg font-bold">✅ Dokumen Ditemukan</h3>
                        <p class="text-sm mt-1">
                            Nomor dokumen ditemukan di Excel DID
                        </p>
                    </div>
                @else
                    <div class="bg-red-100 border border-red-300 text-red-800 px-6 py-4 rounded-lg text-center">
                        <h3 class="text-lg font-bold">❌ Dokumen Tidak Ditemukan</h3>
                        <p class="text-sm mt-1">
                            Nomor dokumen tidak ada di Excel DID
                        </p>
                    </div>
                @endif
            </div>

            {{-- HASIL --}}
            @if ($row)
                <div class="bg-white p-6 rounded-xl shadow border border-gray-200">

                    <h4 class="font-semibold text-gray-700 mb-4">
                        Detail Dokumen
                    </h4>

                    <table class="w-full border-collapse text-sm">
                        <tbody>
                            @foreach ($row as $index => $cell)
                                @if (!empty($cell))
                                    <tr class="border-b last:border-b-0">
                                        <td class="py-2 px-2 font-medium text-gray-600 w-1/4">
                                            Kolom {{ $index + 1 }}
                                        </td>
                                        <td class="py-2 px-2 text-gray-800">
                                            {{ $cell }}
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

{{-- ACTION --}}
<div class="mt-8 text-center space-y-3">
    <a href="{{ route('validasi.index') }}"
       class="inline-block bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg font-semibold">
        Cari Dokumen Lain
    </a>

    <p class="text-xs text-gray-500">
        *File Excel perlu di-upload kembali untuk pencarian selanjutnya
    </p>
</div>

        </div>
    </div>
</x-app-layout>
