<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Debug Hasil Pencarian Nomor
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto bg-white p-6 rounded shadow">

        <p class="mb-4">
            <strong>Nomor yang dicari:</strong> {{ $nomor_input }}
        </p>

        @if ($row)
            <h3 class="font-semibold mb-2">Baris Excel yang ditemukan:</h3>

            <table class="border w-full">
                @foreach ($row as $cell)
                    <tr>
                        <td class="border p-2">{{ $cell }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p class="text-red-600">
                ❌ Nomor dokumen tidak ditemukan di Excel
            </p>
        @endif

    </div>
</x-app-layout>
