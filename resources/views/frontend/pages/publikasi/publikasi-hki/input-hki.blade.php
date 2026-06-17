@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-hki">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Pengajuan HKI
                </h1>
                <p class="text-white text-lg max-w-2xl mx-auto">
                    Ajukan Hak Kekayaan Intelektual dosen secara online
                </p>
            </div>
        </section>

        {{-- FORM --}}
        <section class="max-w-6xl mx-auto px-6 -mt-10 mb-14">

            <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="module_type" value="hki">

                <form action="/hki" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="jenis_layanan" value="hki">

                    {{-- INFORMASI --}}
                    <div class="card-hki mb-6">
                        <div class="card-title">Informasi Ciptaan</div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label">
                                    Jenis Ciptaan
                                </label>

                                <select name="jenis_hki" id="jenis_hki" class="form-input" required>
                                    <option value="">
                                        Pilih Jenis
                                    </option>

                                    <option value="Buku">
                                        Buku
                                    </option>

                                    <option value="Artikel">
                                        Artikel
                                    </option>

                                    <option value="E-Book">
                                        E-Book
                                    </option>

                                    <option value="Program Komputer">
                                        Program Komputer
                                    </option>

                                    <option value="Lainnya">
                                        Lainnya
                                    </option>
                                </select>
                            </div>

                            <div id="lainnyaWrapper" class="hidden">
                                <label class="form-label">
                                    Jenis Ciptaan Lainnya
                                </label>

                                <input type="text" name="jenis_ciptaan_lainnya" id="jenis_ciptaan_lainnya"
                                    class="form-input" placeholder="Masukkan jenis ciptaan">
                            </div>

                            <div>
                                <label class="form-label">Judul Ciptaan</label>
                                <input type="text" name="judul" class="form-input" required>
                            </div>

                            <div class="md:col-span-2">
                                <label class="form-label">Uraian Singkat</label>
                                <textarea name="uraian" rows="4" class="form-input" required></textarea>
                            </div>

                            <div>
                                <label class="form-label">Tanggal Diumumkan</label>
                                <input type="date" name="tanggal" class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Kota Pengumuman</label>
                                <input type="text" name="kota" class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Nomor HKI</label>
                                <input type="text" name="no_hki" class="form-input">
                            </div>

                        </div>
                    </div>

                    {{-- TIM PENCIPTA --}}
                    <div class="card-hki mb-6">
                        <div class="card-title">Tim Pencipta</div>

                        <div id="tim-pencipta" class="space-y-4">

                            <div class="grid grid-cols-12 gap-3 pencipta-item">

                            </div>

                        </div>

                        <button type="button" class="btn-outline mt-4" id="addPencipta">
                            + Tambah Pencipta
                        </button>
                    </div>

                    {{-- DOKUMEN --}}
                    <div class="card-hki mb-6">
                        <div class="card-title">Dokumen Ciptaan</div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">File Ciptaan</label>
                                <input type="file" name="ciptaan" class="form-input">
                            </div>

                            <div>
                                <label class="form-label">KTP</label>
                                <input type="file" name="ktp" class="form-input">
                            </div>

                            <div>
                                <label class="form-label">Tanda Tangan</label>
                                <input type="file" name="ttd" class="form-input">
                            </div>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex flex-col md:flex-row justify-between gap-3 items-center mt-6">

                        <a href="{{ url('/hki/list') }}" class="btn-outline w-full md:w-auto text-center">
                            Lihat Data Pengajuan
                        </a>

                        <button class="btn-submit w-full md:w-auto">
                            Ajukan HKI
                        </button>

                    </div>

                </form>
        </section>
    </div>

    @include('frontend.components.footer')

    <script>
        window.dosens = @json($dosens ?? []);
        document.addEventListener("DOMContentLoaded", () => {

            const jenisSelect =
                document.getElementById("jenis_ciptaan");

            const lainnyaWrapper =
                document.getElementById("lainnyaWrapper");

            const lainnyaInput =
                document.getElementById("jenis_ciptaan_lainnya");

            function toggleLainnya() {

                if (jenisSelect.value === "Lainnya") {

                    lainnyaWrapper.classList.remove("hidden");

                    lainnyaInput.setAttribute("required", true);

                } else {

                    lainnyaWrapper.classList.add("hidden");

                    lainnyaInput.removeAttribute("required");

                    lainnyaInput.value = "";
                }
            }

            toggleLainnya();

            jenisSelect.addEventListener("change", toggleLainnya);

        });
    </script>
@endsection
