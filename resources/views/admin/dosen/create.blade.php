@extends('layouts.admin')

@section('content')
    <div class="container">

        <h3 class="mb-4">Tambah Data Dosen</h3>

        {{-- FORM IMPORT EXCEL --}}
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Import Data Dosen dari Excel
            </div>

            <div class="card-body">

                <form action="/admin/dosen/import" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>Upload File Excel</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>

                    <button class="btn btn-primary">
                        Import Excel
                    </button>

                </form>

            </div>
        </div>


        {{-- FORM INPUT MANUAL --}}
        <div class="card">
            <div class="card-header">
                Input Data Dosen
            </div>

            <div class="card-body">

                <form action="/admin/dosen/store" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Nama Lengkap + Gelar</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>NIDN</label>
                        <input type="text" name="nidn" class="form-control">
                    </div>


                    {{-- FAKULTAS --}}
                    <div class="mb-3">
                        <label>Fakultas</label>
                        <select name="fakultas" id="fakultas" class="form-control" required>

                            <option value="">-- Pilih Fakultas --</option>

                            <option value="PAI">Fakultas Pendidikan Agama Islam</option>
                            <option value="FTI">Fakultas Teknologi Informasi</option>
                            <option value="PERTANIAN">Fakultas Pertanian</option>
                            <option value="FIP">Fakultas Ilmu Pendidikan</option>
                            <option value="EKONOMI">Fakultas Ekonomi</option>

                        </select>
                    </div>


                    {{-- PRODI --}}
                    <div class="mb-3">
                        <label>Program Studi</label>
                        <select name="prodi" id="prodi" class="form-control" required>

                            <option value="">-- Pilih Prodi --</option>

                        </select>
                    </div>

                    <button class="btn btn-success">
                        Simpan Data
                    </button>

                </form>

            </div>
        </div>

    </div>


    {{-- SCRIPT DROPDOWN BERSARANG --}}
    <script>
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

        };

        document.getElementById("fakultas").addEventListener("change", function() {

            let fakultas = this.value;
            let prodi = document.getElementById("prodi");

            prodi.innerHTML = "<option value=''>-- Pilih Prodi --</option>";

            if (prodiData[fakultas]) {

                prodiData[fakultas].forEach(function(item) {

                    let option = document.createElement("option");

                    option.value = item;
                    option.text = item;

                    prodi.appendChild(option);

                });

            }

        });
    </script>
@endsection
