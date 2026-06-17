@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-hki">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Pengajuan ISBN Buku
                </h1>
                <p class="text-white text-lg">
                    Ajukan ISBN buku secara online
                </p>
            </div>
        </section>

        {{-- FORM --}}
        <section class="max-w-6xl mx-auto px-6 -mt-10 mb-14">

            {{-- WAJIB: submit ke submissions.store --}}
            <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- WAJIB: module_type --}}
                <input type="hidden" name="module_type" value="buku">

                {{-- INFORMASI BUKU --}}
                <div class="card-hki mb-6">
                    <div class="card-title">Informasi Buku</div>

                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" class="form-input" value="{{ old('judul') }}" required>
                        </div>

                        <div>
                            <label class="form-label">ISBN (Jika sudah ada)</label>
                            <input type="text" name="isbn" class="form-input" value="{{ old('isbn') }}"
                                placeholder="Contoh: 978-623-xxxx-xx-x">
                        </div>

                        <div>
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" class="form-input" value="{{ old('penerbit') }}"
                                placeholder="Nama Penerbit">
                        </div>
                    </div>
                </div>

                {{-- TIM PENULIS --}}
                <div class="card-hki mb-6">
                    <div class="card-title">Tim Penulis</div>

                    <div id="tim-penulis" class="space-y-3">

                        {{-- PENULIS 1 --}}
                        <div class="grid md:grid-cols-12 gap-3 penulis-item bg-white p-4 rounded-xl border">

                            {{-- wajib untuk validasi --}}
                            <input type="hidden" name="authors[0][author_type]" value="external">
                            <input type="hidden" name="authors[0][role]" value="ketua">
                            <input type="hidden" name="authors[0][urutan]" value="1">

                            <div class="md:col-span-4">
                                <label class="form-label">Nama Penulis</label>
                                <input type="text" name="authors[0][nama_manual]" class="form-input"
                                    value="{{ old('authors.0.nama_manual') }}" placeholder="Nama Penulis" required>
                            </div>

                            <div class="md:col-span-4">
                                <label class="form-label">Fakultas</label>
                                <input type="text" name="authors[0][fakultas]" class="form-input"
                                    value="{{ old('authors.0.fakultas') }}" placeholder="Fakultas">
                            </div>

                            <div class="md:col-span-4">
                                <label class="form-label">Prodi</label>
                                <input type="text" name="authors[0][prodi]" class="form-input"
                                    value="{{ old('authors.0.prodi') }}" placeholder="Program Studi">
                            </div>

                            <div class="md:col-span-12">
                                <button type="button" class="btn-danger removePenulis w-full hidden">
                                    Hapus Penulis
                                </button>
                            </div>
                        </div>

                    </div>

                    <button type="button" class="btn-outline mt-3" id="addPenulis">
                        + Tambah Penulis
                    </button>
                </div>

                {{-- DOKUMEN --}}
                <div class="card-hki mb-6">
                    <div class="card-title">Dokumen Buku</div>

                    <div class="grid md:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" name="tahun" class="form-input" value="{{ old('tahun') }}" required>
                        </div>

                        <div>
                            <label class="form-label">Upload File Buku (PDF)</label>
                            <input type="file" name="file_buku" class="form-input" accept=".pdf" required>
                        </div>
                    </div>
                </div>

                {{-- SUBMIT --}}
                <div class="text-right mb-10">
                    <button type="submit" class="btn-submit">
                        Ajukan ISBN
                    </button>
                </div>

            </form>

        </section>

    </div>

    @include('frontend.components.footer')

    {{-- SCRIPT --}}
    <script>
        let indexPenulis = 1;

        document.getElementById("addPenulis").addEventListener("click", function() {

            const container = document.getElementById("tim-penulis");

            const html = `
                <div class="grid md:grid-cols-12 gap-3 penulis-item bg-white p-4 rounded-xl border">

                    <input type="hidden" name="authors[${indexPenulis}][author_type]" value="external">
                    <input type="hidden" name="authors[${indexPenulis}][role]" value="anggota">
                    <input type="hidden" name="authors[${indexPenulis}][urutan]" value="${indexPenulis + 1}">

                    <div class="md:col-span-4">
                        <label class="form-label">Nama Penulis</label>
                        <input type="text" name="authors[${indexPenulis}][nama_manual]" class="form-input"
                            placeholder="Nama Penulis" required>
                    </div>

                    <div class="md:col-span-4">
                        <label class="form-label">Fakultas</label>
                        <input type="text" name="authors[${indexPenulis}][fakultas]" class="form-input"
                            placeholder="Fakultas">
                    </div>

                    <div class="md:col-span-4">
                        <label class="form-label">Prodi</label>
                        <input type="text" name="authors[${indexPenulis}][prodi]" class="form-input"
                            placeholder="Program Studi">
                    </div>

                    <div class="md:col-span-12">
                        <button type="button" class="btn-danger removePenulis w-full">
                            Hapus Penulis
                        </button>
                    </div>

                </div>
            `;

            container.insertAdjacentHTML("beforeend", html);
            indexPenulis++;
        });

        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("removePenulis")) {
                e.target.closest(".penulis-item").remove();
            }
        });
    </script>
@endsection
