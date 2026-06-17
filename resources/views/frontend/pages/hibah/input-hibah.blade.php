@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        ```
        {{-- HERO --}}
        <section class="hero-hki">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white mb-4">
                    Pengajuan Hibah Internal
                </h1>

                <p class="text-white text-lg max-w-2xl mx-auto">
                    Form pengajuan proposal hibah internal penelitian
                </p>

            </div>
        </section>

        <section class="max-w-6xl mx-auto px-6 -mt-10 mb-14">

            <form action="{{ route('hibah.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="type" value="hibah">

                {{-- INFORMASI PROPOSAL --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                    <h2 class="text-xl font-semibold text-gray-800 mb-5">
                        Informasi Proposal
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="md:col-span-2">
                            <label class="form-label">
                                Judul Proposal
                            </label>

                            <input type="text" name="title" class="form-input" required>
                        </div>

                        <div>
                            <label class="form-label">
                                Skema Hibah
                            </label>

                            <select name="scheme" class="form-input" required>

                                <option value="">
                                    Pilih Skema
                                </option>

                                <option value="Penelitian Dasar">
                                    Penelitian Dasar
                                </option>

                                <option value="Penelitian Terapan">
                                    Penelitian Terapan
                                </option>

                                <option value="Pengabdian">
                                    Pengabdian
                                </option>

                            </select>
                        </div>

                        <div>
                            <label class="form-label">
                                Tahun Usulan
                            </label>

                            <input type="number" name="year" class="form-input" value="{{ date('Y') }}" required>
                        </div>

                        <div class="md:col-span-2">
                            <label class="form-label">
                                Ringkasan Proposal
                            </label>

                            <textarea name="summary" rows="5" class="form-input"></textarea>
                        </div>

                    </div>

                </div>

                {{-- KETUA PENGUSUL --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                    <h2 class="text-xl font-semibold text-gray-800 mb-5">
                        Ketua Pengusul
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                        <div>
                            <label class="form-label">
                                Ketua Pengusul
                            </label>

                            <select name="ketua_dosen_id" id="ketua_dosen_id" class="form-input" required>

                                <option value="">
                                    Pilih Dosen
                                </option>

                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->id }}" data-fakultas="{{ $dosen->fakultas }}"
                                        data-prodi="{{ $dosen->prodi }}">
                                        {{ $dosen->nama }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="form-label">
                                Fakultas
                            </label>

                            <input type="text" id="ketua_fakultas" class="form-input bg-gray-100"
                                placeholder="Otomatis terisi" readonly>
                        </div>

                        <div>
                            <label class="form-label">
                                Program Studi
                            </label>

                            <input type="text" id="ketua_prodi" class="form-input bg-gray-100"
                                placeholder="Otomatis terisi" readonly>
                        </div>

                    </div>

                </div>

                {{-- TIM PENELITI --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                    <div class="flex items-center justify-between mb-5">

                        <h2 class="text-xl font-semibold text-gray-800">
                            Tim Peneliti
                        </h2>

                        <button type="button" id="btn-add-member"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">

                            + Tambah Anggota

                        </button>

                    </div>

                    <div id="tim-container" class="space-y-4"></div>

                </div>

                {{-- DOKUMEN --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                    <h2 class="text-xl font-semibold text-gray-800 mb-5">
                        Dokumen Pendukung
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                        <div>
                            <label class="form-label">
                                Proposal (PDF)
                            </label>

                            <input type="file" name="proposal" class="form-input" accept=".pdf">

                            <p class="text-xs text-gray-500 mt-1">
                                Format PDF, maksimal 10 MB
                            </p>
                        </div>

                        <div>
                            <label class="form-label">
                                RAB (PDF)
                            </label>

                            <input type="file" name="rab" class="form-input" accept=".pdf">

                            <p class="text-xs text-gray-500 mt-1">
                                Format PDF, maksimal 10 MB
                            </p>
                        </div>

                        <div>
                            <label class="form-label">
                                Surat Pernyataan (PDF)
                            </label>

                            <input type="file" name="statement" class="form-input" accept=".pdf">

                            <p class="text-xs text-gray-500 mt-1">
                                Format PDF, maksimal 10 MB
                            </p>
                        </div>

                    </div>

                </div>

                {{-- ACTION --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">

                    <a href="/pengajuan/hibah-internal/tracking"
                        class="w-full md:w-auto px-6 py-3 border border-gray-300 rounded-lg text-center hover:bg-gray-100 transition">
                        Tracking Pengajuan
                    </a>

                    <button type="submit"
                        class="w-full md:w-auto px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">

                        Ajukan Hibah Internal

                    </button>

                </div>

            </form>

        </section>
        ```

    </div>

    @include('frontend.components.footer')
@endsection

@section('scripts')
    <script>
        window.dosens = @json($dosens);

        const ketuaSelect = document.getElementById('ketua_dosen_id');
        const ketuaFakultas = document.getElementById('ketua_fakultas');
        const ketuaProdi = document.getElementById('ketua_prodi');

        ketuaSelect?.addEventListener('change', function() {

            const selected =
                this.options[this.selectedIndex];

            ketuaFakultas.value =
                selected.dataset.fakultas || '';

            ketuaProdi.value =
                selected.dataset.prodi || '';

        });
    </script>
@endsection
