@extends('layouts.admin')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="bi bi-journal-text me-2"></i>
                <h5 class="mb-0">Tambah Data Pengabdian</h5>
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

                <form action="{{ route('admin.pengabdian.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">

                        {{-- JUDUL --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-book me-1"></i> Judul pengabdian
                            </label>
                            <input type="text" name="judul" class="form-control form-control-lg"
                                placeholder="Masukkan judul pengabdian">
                        </div>

                        {{-- TIM PENELITI --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-people me-1"></i> Tim Peneliti
                            </label>

                            <div id="tim-peneliti">

                                <div class="row mb-2 peneliti-item">

                                    <div class="col-md-4">
                                        <input type="text" name="peneliti_nama[]" class="form-control"
                                            placeholder="Nama Peneliti">
                                    </div>

                                    <div class="col-md-3">
                                        <select name="peneliti_fakultas[]" class="form-select fakultas">
                                            <option value="">Pilih Fakultas</option>
                                            <option value="PAI">Fakultas Agama Islam</option>
                                            <option value="FTI">Fakultas Teknologi Informasi</option>
                                            <option value="PERTANIAN">Fakultas Pertanian</option>
                                            <option value="FIP">Fakultas Ilmu Pendidikan</option>
                                            <option value="EKONOMI">Fakultas Ekonomi</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <select name="peneliti_prodi[]" class="form-select prodi">
                                            <option value="">Pilih Prodi</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger removePeneliti">
                                            Hapus
                                        </button>
                                    </div>

                                </div>

                            </div>

                            <button type="button" class="btn btn-primary mt-2" id="addPeneliti">
                                + Tambah Peneliti
                            </button>

                        </div>

                        {{-- TAHUN --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar me-1"></i> Tahun
                            </label>
                            <input type="number" name="tahun" class="form-control" placeholder="2024">
                        </div>

                        {{-- SKEMA --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-diagram-3 me-1"></i> Skema pengabdian
                            </label>
                            <input type="text" name="skema" class="form-control" placeholder="Hibah Internal / DRTPM">
                        </div>

                        {{-- SUMBER DANA --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-cash-stack me-1"></i> Sumber Dana
                            </label>
                            <input type="text" name="sumber_dana" class="form-control"
                                placeholder="Internal / DRTPM / Kemendikbud">
                        </div>

                        {{-- JUMLAH PENDANAAN --}}
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Pendanaan</label>
                            <input type="number" name="jumlah_pendanaan" class="form-control"
                                placeholder="Contoh: 50000000">
                        </div>

                        {{-- OUTPUT / LUARAN pengabdian --}}
                        <div class="col-md-4">
                            <label class="form-label">Output / Luaran pengabdian</label>
                            <select name="luaran" class="form-select">
                                <option value="">Pilih Luaran</option>
                                <option value="Jurnal Nasional">Jurnal Nasional</option>
                                <option value="Jurnal Internasional">Jurnal Internasional</option>
                                <option value="HKI">HKI</option>
                                <option value="Buku">Buku</option>
                                <option value="Prototype">Prototype</option>
                                <option value="Teknologi Tepat Guna">Teknologi Tepat Guna</option>
                            </select>
                        </div>

                        {{-- LINK LUARAN --}}
                        <div class="col-md-4">
                            <label class="form-label">Link Luaran</label>
                            <input type="url" name="link_luaran" class="form-control" placeholder="https://doi.org/...">
                        </div>

                        {{-- FILE --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-file-earmark-arrow-up me-1"></i> Upload Laporan Akhir
                            </label>
                            <input type="file" name="laporan_akhir" class="form-control">
                            <small class="text-muted">Format file: PDF atau DOCX</small>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('admin.pengabdian.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save"></i> Simpan Data
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        // dropdown bersarang tim peneliti
        document.addEventListener('change', function(e) {

            if (e.target.classList.contains('fakultas')) {

                let fakultas = e.target.value
                let row = e.target.closest('.peneliti-item')
                let prodi = row.querySelector('.prodi')

                prodi.innerHTML = '<option value="">Pilih Prodi</option>'

                if (prodiData[fakultas]) {

                    prodiData[fakultas].forEach(function(item) {

                        let option = document.createElement('option')
                        option.value = item
                        option.text = item

                        prodi.appendChild(option)

                    })

                }

            }

        })

        // tambah peneliti
        document.getElementById('addPeneliti').addEventListener('click', function() {

            let html = `
                <div class="row mb-2 peneliti-item">

                    <div class="col-md-4">
                        <input type="text" name="peneliti_nama[]" class="form-control"
                            placeholder="Nama Peneliti">
                    </div>

                    <div class="col-md-3">
                        <select name="peneliti_fakultas[]" class="form-select fakultas">
                            <option value="">Pilih Fakultas</option>
                            <option value="PAI">Fakultas Agama Islam</option>
                            <option value="FTI">Fakultas Teknologi Informasi</option>
                            <option value="PERTANIAN">Fakultas Pertanian</option>
                            <option value="FIP">Fakultas Ilmu Pendidikan</option>
                            <option value="EKONOMI">Fakultas Ekonomi</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="peneliti_prodi[]" class="form-select prodi">
                            <option value="">Pilih Prodi</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger removePeneliti">
                            Hapus
                        </button>
                    </div>

                </div>
            `
            document.getElementById('tim-peneliti').insertAdjacentHTML('beforeend', html)

        })


        // hapus peneliti
        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('removePeneliti')) {
                e.target.closest('.peneliti-item').remove()
            }

        })
        const prodiData = {

            PAI: [
                "Pendidikan Agama Islam",
                "Pendidikan Bahasa Arab",
                "Ekonomi Syariah"
            ],

            FTI: [
                "Sistem Informasi",
                "Informatika"
            ],

            PERTANIAN: [
                "Agribisnis",
                "Agroekoteknologi",
                "Teknologi Hasil Pertanian",
                "Rekayasa Pertanian & Biosistem"
            ],

            FIP: [
                "Pendidikan Matematika",
                "Pendidikan Biologi",
                "Pendidikan Fisika",
                "Pendidikan Bahasa Inggris"
            ],

            EKONOMI: [
                "Manajemen"
            ]

        }

        const fakultas = document.getElementById('fakultas')
        const prodi = document.getElementById('prodi')

        fakultas.addEventListener('change', function() {

            let selected = this.value

            prodi.innerHTML = '<option value="">Pilih Prodi</option>'

            if (prodiData[selected]) {

                prodiData[selected].forEach(function(item) {

                    let option = document.createElement('option')

                    option.value = item
                    option.text = item

                    prodi.appendChild(option)

                })

            }

        })
    </script>
@endsection
