<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Validasi Dokumen
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto">

            {{-- CARD --}}
            <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">

                {{-- ALERT --}}
                @if (session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('validasi.process') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- MODE --}}
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Mode Proses
                        </label>

                        <div class="flex gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="mode" value="lookup" checked
                                    class="text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">Cari Data Dokumen</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="mode" value="validate"
                                    class="text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">Validasi Dokumen</span>
                            </label>
                        </div>
                    </div>

                    {{-- UPLOAD --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Excel DID
                        </label>
                        <input type="file" name="excel"
                            class="block w-full text-sm text-gray-700
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-md file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-blue-50 file:text-blue-700
                                        hover:file:bg-blue-100"
                            required>
                    </div>

                    {{-- NOMOR --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Dokumen
                        </label>
                        <input type="text" name="nomor_dokumen" placeholder="Contoh: PIM-SIS-LP-001"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2
                                        focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                    </div>

                    {{-- VALIDASI ONLY --}}
                    <div class="mb-6 field-validasi">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Dokumen
                        </label>
                        <input type="text" name="judul_dokumen"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2
                                        focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div class="mb-6 field-validasi">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Dokumen
                        </label>
                        <input type="date" name="tanggal_input"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2
                                        focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div class="mb-8 field-validasi">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Revisi Dokumen
                        </label>
                        <input type="text" name="revisi_input" placeholder="Contoh: 00"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2
                                        focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700
                                        text-white font-semibold
                                        px-8 py-2 rounded-lg
                                        transition duration-150">
                            Gass Cek
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPT TOGGLE --}}
    <script>
        const modeRadios = document.querySelectorAll('input[name="mode"]');
        const validasiFields = document.querySelectorAll('.field-validasi');

        function toggleFields() {
            const mode = document.querySelector('input[name="mode"]:checked').value;
            validasiFields.forEach(field => {
                field.style.display = (mode === 'validate') ? 'block' : 'none';
            });
        }

        modeRadios.forEach(radio => {
            radio.addEventListener('change', toggleFields);
        });

        toggleFields();
    </script>
</x-app-layout>
