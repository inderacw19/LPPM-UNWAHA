@extends('layouts.admin')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="bi bi-journal me-2"></i>
                <h5 class="mb-0">Tambah Data Publikasi Jurnal</h5>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.publikasi-jurnal.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">

                        {{-- JUDUL --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold"><i class="bi bi-book me-1"></i> Judul Publikasi</label>
                            <input type="text" name="judul" class="form-control form-control-lg"
                                placeholder="Masukkan judul publikasi" required>
                        </div>

                        {{-- NAMA JURNAL --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-journal-text me-1"></i> Nama
                                Jurnal</label>
                            <input type="text" name="nama_jurnal" class="form-control" placeholder="Masukkan nama jurnal"
                                required>
                        </div>

                        {{-- TIM PENULIS --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold"><i class="bi bi-people me-1"></i> Tim Penulis</label>

                            <div id="tim-penulis">

                                <div class="row mb-2 penulis-item">

                                    <div class="col-md-4">
                                        <input type="text" name="penulis_nama[]" class="form-control"
                                            placeholder="Nama Penulis" required>
                                    </div>

                                    <div class="col-md-3">
                                        <select name="penulis_fakultas[]" class="form-select fakultas" required>
                                            <option value="">Pilih Fakultas</option>
                                            <option value="PAI">Fakultas Agama Islam</option>
                                            <option value="FTI">Fakultas Teknologi Informasi</option>
                                            <option value="PERTANIAN">Fakultas Pertanian</option>
                                            <option value="FIP">Fakultas Ilmu Pendidikan</option>
                                            <option value="EKONOMI">Fakultas Ekonomi</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <select name="penulis_prodi[]" class="form-select prodi" required>
                                            <option value="">Pilih Prodi</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger removePenulis">Hapus</button>
                                    </div>

                                </div>

                            </div>

                            <button type="button" class="btn btn-primary mt-2" id="addPenulis">+ Tambah Penulis</button>

                        </div>

                        {{-- JENIS JURNAL --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold"><i class="bi bi-card-list me-1"></i> Jenis Jurnal</label>
                            <select name="jenis_jurnal" class="form-select" required>
                                <option value="">Pilih Jenis</option>
                                <option value="SINTA 1">SINTA 1</option>
                                <option value="SINTA 2">SINTA 2</option>
                                <option value="SINTA 3">SINTA 3</option>
                                <option value="SINTA 4">SINTA 4</option>
                                <option value="SINTA 5">SINTA 5</option>
                                <option value="SINTA 6">SINTA 6</option>
                                <option value="TIDAK TERAKREDITAS">TIDAK TERAKREDITAS</option>
                                <option value="PROCEEDING">PROCEEDING</option>
                                <option value="Scopus Non Q">Scopus Non Q</option>
                                <option value="Scopus Q1">Scopus Q1</option>
                                <option value="Scopus Q2">Scopus Q2</option>
                                <option value="Scopus Q3">Scopus Q3</option>
                                <option value="Scopus Q4">Scopus Q4</option>
                            </select>
                        </div>

                        {{-- TAHUN --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold"><i class="bi bi-calendar me-1"></i> Tahun</label>
                            <input type="number" name="tahun" class="form-control" placeholder="2024" required>
                        </div>

                        {{-- URL --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold"><i class="bi bi-link-45deg me-1"></i> URL
                                Publikasi</label>
                            <input type="url" name="url" class="form-control" placeholder="Masukkan URL publikasi">
                        </div>

                        {{-- FILE PUBLIKASI --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-file-earmark-arrow-up me-1"></i> Upload
                                Berkas</label>
                            <input type="file" name="file" class="form-control">
                            <small class="text-muted">Format file: PDF atau DOCX</small>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.publikasi-jurnal.index') }}" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-success px-4"><i class="bi bi-save"></i> Simpan
                            Data</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const prodiData = {
            PAI: ["Pendidikan Agama Islam", "Pendidikan Bahasa Arab", "Ekonomi Syariah"],
            FTI: ["Sistem Informasi", "Informatika"],
            PERTANIAN: ["Agribisnis", "Agroekoteknologi", "Teknologi Hasil Pertanian",
                "Rekayasa Pertanian & Biosistem"],
            FIP: ["Pendidikan Matematika", "Pendidikan Biologi", "Pendidikan Fisika", "Pendidikan Bahasa Inggris"],
            EKONOMI: ["Manajemen"]
        };

        const dosens = @json($dosens);

        let penulisIndex = 0;

        function normalizeName(name) {
            return name.toLowerCase()
                .replace(/[.,]/g, '')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function fillProdiOptions(fakultasSelect, prodiSelect, selectedProdi = null) {
            prodiSelect.innerHTML = '<option value="">Pilih Prodi</option>';

            if (prodiData[fakultasSelect.value]) {
                prodiData[fakultasSelect.value].forEach(item => {
                    let option = document.createElement("option");
                    option.value = item;
                    option.text = item;

                    if (selectedProdi && selectedProdi === item) {
                        option.selected = true;
                    }

                    prodiSelect.appendChild(option);
                });
            }
        }

        function autoFillDosen(index) {
            const namaInput = document.querySelector(`#author_nama_${index}`);
            const fakultasSelect = document.querySelector(`#author_fakultas_${index}`);
            const prodiSelect = document.querySelector(`#author_prodi_${index}`);
            const roleInput = document.querySelector(`#author_role_${index}`);
            const dosenIdInput = document.querySelector(`#author_dosen_id_${index}`);

            if (!namaInput || !fakultasSelect || !prodiSelect) return;

            const nama = normalizeName(namaInput.value);

            const dosen = dosens.find(d => normalizeName(d.nama) === nama);

            if (dosen) {
                // isi otomatis dari master dosen
                fakultasSelect.value = dosen.fakultas;
                fillProdiOptions(fakultasSelect, prodiSelect, dosen.prodi);

                // lock dropdown tapi tetap terkirim (pakai pointer-events)
                fakultasSelect.style.pointerEvents = "none";
                fakultasSelect.style.backgroundColor = "#e9ecef";

                prodiSelect.style.pointerEvents = "none";
                prodiSelect.style.backgroundColor = "#e9ecef";

                if (roleInput) roleInput.value = "DOSEN";
                if (dosenIdInput) dosenIdInput.value = dosen.id;

            } else {
                // manual input (mahasiswa)
                fakultasSelect.style.pointerEvents = "auto";
                fakultasSelect.style.backgroundColor = "";

                prodiSelect.style.pointerEvents = "auto";
                prodiSelect.style.backgroundColor = "";

                if (roleInput) roleInput.value = "MAHASISWA";
                if (dosenIdInput) dosenIdInput.value = "";
            }
        }

        // dropdown prodi otomatis mengikuti fakultas
        document.addEventListener("change", function(e) {
            if (e.target.classList.contains("fakultas")) {
                let row = e.target.closest(".penulis-item");
                let prodiSelect = row.querySelector(".prodi");

                fillProdiOptions(e.target, prodiSelect);
            }
        });

        // tambah penulis
        document.getElementById("addPenulis").addEventListener("click", function() {
            penulisIndex++;

            let html = `
            <div class="row mb-2 penulis-item">

                <div class="col-md-4">
                    <input type="text"
                        name="authors[${penulisIndex}][nama]"
                        id="author_nama_${penulisIndex}"
                        class="form-control"
                        placeholder="Nama Penulis"
                        onkeyup="autoFillDosen(${penulisIndex})"
                        onchange="autoFillDosen(${penulisIndex})"
                        required>
                </div>

                <div class="col-md-3">
                    <select name="authors[${penulisIndex}][fakultas]"
                        id="author_fakultas_${penulisIndex}"
                        class="form-select fakultas"
                        required>
                        <option value="">Pilih Fakultas</option>
                        <option value="PAI">Fakultas Agama Islam</option>
                        <option value="FTI">Fakultas Teknologi Informasi</option>
                        <option value="PERTANIAN">Fakultas Pertanian</option>
                        <option value="FIP">Fakultas Ilmu Pendidikan</option>
                        <option value="EKONOMI">Fakultas Ekonomi</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="authors[${penulisIndex}][prodi]"
                        id="author_prodi_${penulisIndex}"
                        class="form-select prodi"
                        required>
                        <option value="">Pilih Prodi</option>
                    </select>
                </div>

                <input type="hidden"
                    name="authors[${penulisIndex}][role]"
                    id="author_role_${penulisIndex}"
                    value="MAHASISWA">

                <input type="hidden"
                    name="authors[${penulisIndex}][dosen_id]"
                    id="author_dosen_id_${penulisIndex}"
                    value="">

                <div class="col-md-2">
                    <button type="button" class="btn btn-danger removePenulis w-100">
                        Hapus
                    </button>
                </div>
            </div>
        `;

            document.getElementById("tim-penulis").insertAdjacentHTML("beforeend", html);
        });

        // hapus penulis
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("removePenulis")) {
                e.target.closest(".penulis-item").remove();
            }
        });
    </script>
@endsection
