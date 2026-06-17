@extends('frontend.layout.app')

@section('content')

    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-hki">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white mb-4">
                    Pengajuan Publikasi Jurnal Mahasiswa
                </h1>

                <p class="text-white text-lg max-w-2xl mx-auto">
                    Form pengajuan publikasi jurnal berbasis sistem universal submission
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

                <input type="hidden" name="module_type" value="jurnal_ta">

                {{-- =========================
                DATA DOSEN & MAHASISWA
            ========================== --}}
                <div class="card-hki mb-6">

                    <div class="card-title">
                        Data Pembimbing & Mahasiswa
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        {{-- DOSEN 1 --}}
                        <div>
                            <label class="form-label">Dosen Pembimbing 1</label>
                            <select name="dosen1_id" id="dosen1_id" class="form-input" required>
                                <option value="">Pilih Dosen</option>
                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->id }}" data-nidn="{{ $dosen->nidn }}">
                                        {{ $dosen->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label">NIDN</label>
                            <input type="text" id="nidn1" class="form-input bg-gray-100" readonly>
                        </div>

                        {{-- DOSEN 2 --}}
                        <div>
                            <label class="form-label">Dosen Pembimbing 2</label>
                            <select name="dosen2_id" id="dosen2_id" class="form-input" required>
                                <option value="">Pilih Dosen</option>
                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->id }}" data-nidn="{{ $dosen->nidn }}">
                                        {{ $dosen->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label">NIDN</label>
                            <input type="text" id="nidn2" class="form-input bg-gray-100" readonly>
                        </div>

                        {{-- MAHASISWA --}}
                        <div>
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text" name="nama_mahasiswa" id="nama_mahasiswa" class="form-input" required>
                        </div>

                        <div>
                            <label class="form-label">Fakultas</label>
                            <select name="fakultas" id="fakultas" class="form-input" required>
                                <option value="">Pilih Fakultas</option>
                                <option value="FAI">Fakultas Agama Islam</option>
                                <option value="FTI">Fakultas Teknologi Informasi</option>
                                <option value="FP">Fakultas Pertanian</option>
                                <option value="FIP">Fakultas Ilmu Pendidikan</option>
                                <option value="FE">Fakultas Ekonomi</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Program Studi</label>
                            <select name="prodi" id="prodi" class="form-input" required>
                                <option value="">Pilih Program Studi</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Posisi Penulis Mahasiswa</label>
                            <select name="urutan_penulis" id="urutan_penulis" class="form-input" required>
                                <option value="">Pilih Posisi</option>
                                <option value="1">Penulis ke-1</option>
                                <option value="2">Penulis ke-2</option>
                            </select>

                            <p class="form-desc">
                                Dosen Pembimbing 2 otomatis menjadi penulis terakhir
                            </p>
                        </div>

                    </div>
                </div>


                {{-- =========================
                INFORMASI JURNAL
            ========================== --}}
                <div class="card-hki mb-6">

                    <div class="card-title">
                        Informasi Publikasi Jurnal
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="form-label">Tahun TA</label>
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
                            <p class="form-desc">Opsional jika sudah publish</p>
                        </div>

                    </div>
                </div>


                {{-- =========================
                PREVIEW AUTHOR (TETAP ADA)
            ========================== --}}
                <div class="card-hki mb-6">
                    <div class="card-title">
                        Preview Tim Penulis
                    </div>

                    <div id="timPenulis"></div>
                </div>


                {{-- FILE --}}
                <div class="card-hki mb-6">
                    <div class="card-title">
                        Dokumen Pendukung
                    </div>

                    <div>
                        <label class="form-label">Upload LoA / Accepted</label>
                        <input type="file" name="file_loa" class="form-input">
                    </div>
                </div>


                {{-- BUTTON --}}
                <div class="flex justify-between">

                    <a href="{{ route('publikasi.jurnal.index') }}" class="btn-outline">
                        Kembali
                    </a>

                    <button type="submit" class="btn-submit">
                        Ajukan Publikasi
                    </button>

                </div>

            </form>

        </section>
    </div>


    {{-- =========================
    JS (DIPERTAHANKAN + ADJUST OUTPUT authors[])
========================= --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const prodiData = {
            FAI: ['Pendidikan Agama Islam', 'Ekonomi Syariah', 'Pendidikan Bahasa Arab'],
            FTI: ['Informatika', 'Sistem Informasi'],
            FP: ['Agroteknologi', 'Agribisnis', 'Teknologi Hasil Pertanian', 'Rekayasa Pertanian dan Biosistem'],
            FIP: ['Pendidikan Matematika', 'Pendidikan Biologi', 'Pendidikan Bahasa Inggris', 'Pendidikan Fisika'],
            FE: ['Manajemen']
        };

        function setNidn(select, target) {
            let nidn = $(select).find(':selected').data('nidn') || '';
            $(target).val(nidn);
            generateAuthors();
        }

        $('#fakultas').change(function() {
            let f = $(this).val();
            let html = '<option value="">Pilih Program Studi</option>';

            if (prodiData[f]) {
                prodiData[f].forEach(p => {
                    html += `<option value="${p}">${p}</option>`;
                });
            }

            $('#prodi').html(html);
        });

        function generateAuthors() {

            let dosen1 = $('#dosen1_id option:selected').text().trim();
            let dosen2 = $('#dosen2_id option:selected').text().trim();
            let mhs = $('#nama_mahasiswa').val().trim();
            let posisi = $('#urutan_penulis').val();

            if (!dosen1 || !dosen2 || !mhs || !posisi) {
                $('#timPenulis').html('');
                return;
            }

            let authors = [];

            if (posisi == '1') {
                authors = [{
                        nama: mhs,
                        type: 'mahasiswa'
                    },
                    {
                        nama: dosen1,
                        type: 'dosen'
                    },
                    {
                        nama: dosen2,
                        type: 'dosen'
                    }
                ];
            } else {
                authors = [{
                        nama: dosen1,
                        type: 'dosen'
                    },
                    {
                        nama: mhs,
                        type: 'mahasiswa'
                    },
                    {
                        nama: dosen2,
                        type: 'dosen'
                    }
                ];
            }

            let html = '';

            authors.forEach((a, i) => {
                html += `
            <div class="grid md:grid-cols-12 gap-2 mb-2">

                <div class="md:col-span-2">
                    <input class="form-input bg-gray-100" readonly value="Penulis ${i+1}">
                </div>

                <div class="md:col-span-10">
                    <input class="form-input bg-gray-100" readonly value="${a.nama}">

                    <input type="hidden" name="authors[${i}][author_type]" value="${a.type}">
                    <input type="hidden" name="authors[${i}][nama_manual]" value="${a.type !== 'dosen' ? a.nama : ''}">
                    <input type="hidden" name="authors[${i}][author_id]" value="">
                    <input type="hidden" name="authors[${i}][role]" value="${i === 0 ? 'ketua' : 'anggota'}">
                    <input type="hidden" name="authors[${i}][urutan]" value="${i+1}">
                </div>

            </div>`;
            });

            $('#timPenulis').html(html);
        }

        $('#dosen1_id').change(() => setNidn('#dosen1_id', '#nidn1'));
        $('#dosen2_id').change(() => setNidn('#dosen2_id', '#nidn2'));

        $('#nama_mahasiswa, #urutan_penulis').on('input change', generateAuthors);
    </script>

@endsection
