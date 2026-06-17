@extends('frontend.layout.app')

@section('content')

    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-hki">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white mb-4">
                    Pengajuan Publikasi Artikel Mandiri Dosen
                </h1>

                <p class="text-white text-lg max-w-2xl mx-auto">
                    Form klaim insentif publikasi Sinta / Scopus berbasis submission universal
                </p>

            </div>
        </section>

        {{-- FORM --}}
        <section class="max-w-6xl mx-auto px-6 -mt-10 mb-14">

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl mb-6">
                    <b>Terjadi kesalahan:</b>
                    <ul class="list-disc pl-5 mt-2 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="module_type" value="jurnal_dosen">

                {{-- =========================
            TIM PENULIS (REUSABLE COMPONENT)
            ========================== --}}
                @include('frontend.components.team-author', [
                    'dosens' => $dosens,
                ])


                {{-- =========================
            INFORMASI JURNAL
            ========================== --}}
                <div class="card-hki mb-6">

                    <div class="card-title">
                        Informasi Publikasi Jurnal
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="form-label">Tahun Publikasi</label>
                            <input type="number" name="tahun_ta" class="form-input" required>
                        </div>

                        <div>
                            <label class="form-label">Jenis Publikasi</label>
                            <select name="jenis_publikasi" class="form-input" required>
                                <option value="">Pilih Jenis</option>
                                <option value="Sinta 1">Sinta 1</option>
                                <option value="Sinta 2">Sinta 2</option>
                                <option value="Sinta 3">Sinta 3</option>
                                <option value="Sinta 4">Sinta 4</option>
                                <option value="Sinta 5">Sinta 5</option>
                                <option value="Sinta 6">Sinta 6</option>
                                <option value="Scopus Q1">Scopus Q1</option>
                                <option value="Scopus Q2">Scopus Q2</option>
                                <option value="Scopus Q3">Scopus Q3</option>
                                <option value="Scopus Q4">Scopus Q4</option>
                                <option value="Proceeding">Proceeding</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="form-label">Judul Artikel</label>
                            <input type="text" name="judul_artikel" class="form-input" required>
                        </div>

                        <div>
                            <label class="form-label">Nama Jurnal</label>
                            <input type="text" name="nama_jurnal" class="form-input" required>
                        </div>

                        <div>
                            <label class="form-label">Link Jurnal</label>
                            <input type="url" name="link_jurnal" class="form-input">
                        </div>

                    </div>
                </div>

                {{-- FILE --}}
                <div class="card-hki mb-6">
                    <div class="card-title">Dokumen Pendukung</div>

                    <input type="file" name="file_loa" class="form-input">
                </div>

                {{-- BUTTON --}}
                <div class="flex justify-between">

                    <a href="{{ route('publikasi.jurnal.index') }}" class="btn-outline">
                        Kembali
                    </a>

                    <button type="submit" class="btn-submit">
                        Ajukan Klaim Insentif
                    </button>

                </div>

            </form>

        </section>
    </div>

@endsection
