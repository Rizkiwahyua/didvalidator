<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Klasifikasi Dokumen
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto">

            {{-- UPLOAD --}}
            <div class="bg-white p-6 rounded-xl shadow border mb-8">
                <form method="POST" action="{{ route('klasifikasi.process') }}" enctype="multipart/form-data">
                    @csrf

                    <h3 class="text-lg font-semibold mb-4">File DID</h3>

                    <div class="flex items-center gap-4">
                        <input type="file" name="excel" required
                               class="block w-full text-sm
                               file:mr-4 file:py-2 file:px-4
                               file:rounded-md file:border-0
                               file:text-sm file:font-semibold
                               file:bg-blue-50 file:text-blue-700
                               hover:file:bg-blue-100">

                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                            Proses
                        </button>
                    </div>
                </form>
            </div>

            {{-- GRID CARD --}}
            @if (!empty($hasil))
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 mb-10">
                    @foreach ($hasil as $kode => $jumlah)
                        <button type="button"
                                data-kode="{{ $kode }}"
                                class="kode-card bg-white rounded-xl shadow p-6 text-center
                                       hover:shadow-lg hover:ring-2 hover:ring-blue-400 transition">

                            <div class="text-2xl font-bold text-gray-800">
                                {{ $kode }}
                            </div>
                            <div class="text-sm text-gray-500 mt-2">
                                {{ $jumlah }} Dokumen
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- DETAIL TABLE --}}
            @if (!empty($detail) && !empty($header))
                @foreach ($detail as $kode => $rows)
                    <div class="detail-section bg-white rounded-xl shadow p-6 mb-6 hidden"
                         data-detail="{{ $kode }}">

                        <h3 class="text-lg font-semibold mb-4">
                            Detail Dokumen – {{ $kode }}
                        </h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        @foreach ($header as $head)
                                            <th class="border px-3 py-2 text-left font-semibold text-gray-700">
                                                {{ $head }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
@foreach ($rows as $row)
<tr>
    <td>{{ $row['formula'] }}</td>
    <td>{{ $row['judul'] }}</td>
    <td>{{ $row['nomor'] }}</td>
    <td>{{ $row['status'] }}</td>
    <td>{{ $row['tanggal'] }}</td>
    <td>{{ $row['ket'] }}</td>
</tr>
@endforeach
</tbody>

                            </table>
                        </div>

                    </div>
                @endforeach
            @endif

        </div>
    </div>

    {{-- JS FINAL (PASTI JALAN) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const cards   = document.querySelectorAll('.kode-card');
            const details = document.querySelectorAll('.detail-section');

            cards.forEach(card => {
                card.addEventListener('click', function () {

                    const kode = this.dataset.kode;

                    // sembunyikan semua detail
                    details.forEach(d => d.classList.add('hidden'));

                    // tampilkan detail sesuai kode
                    const target = document.querySelector(`[data-detail="${kode}"]`);
                    if (target) {
                        target.classList.remove('hidden');
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

        });
    </script>
</x-app-layout>
