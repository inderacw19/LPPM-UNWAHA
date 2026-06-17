@extends('layouts.admin')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="bi bi-book me-2"></i>
                <h5 class="mb-0">Tambah Data Publikasi Buku</h5>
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

                <form action="{{ route('admin.publikasi-buku.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">

                        {{-- JUDUL --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>

                        {{-- TAHUN --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tahun</label>
                            <input type="number" name="tahun" class="form-control" required>
                        </div>

                        {{-- ISBN --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">ISBN</label>
                            <input type="text" name="isbn" class="form-control">
                        </div>

                        {{-- PENERBIT --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control">
                        </div>

                        {{-- FILE --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">File Buku</label>
                            <input type="file" name="file_buku" class="form-control">
                        </div>

                        {{-- TIM PENULIS --}}
                        <div class="col-md-12">

                            <label class="form-label fw-semibold">Tim Penulis</label>

                            <div id="tim-pencipta">

                                {{-- PENULIS 1 --}}
                                <div class="row mb-2 pencipta-item">

                                    {{-- NAMA --}}
                                    <div class="col-md-3">
                                        <input type="text" name="authors[0][nama]" class="form-control"
                                            placeholder="Nama" required>
                                    </div>

                                    {{-- KHUSUS PENULIS 1 --}}
                                    <div class="col-md-3">
                                        <input type="text" name="authors[0][alamat]" class="form-control"
                                            placeholder="Alamat">
                                    </div>

                                    <div class="col-md-2">
                                        <input type="text" name="authors[0][nik]" class="form-control" placeholder="NIK">
                                    </div>

                                    <div class="col-md-2">
                                        <input type="text" name="authors[0][no_hp]" class="form-control"
                                            placeholder="No HP">
                                    </div>

                                    {{-- FAKULTAS --}}
                                    <div class="col-md-1">
                                        <select name="authors[0][fakultas]" class="form-select fakultas" required>
                                            <option value="">Fak</option>
                                            <option value="FAI">FAI</option>
                                            <option value="FTI">FTI</option>
                                            <option value="FP">FP</option>
                                            <option value="FIP">FIP</option>
                                            <option value="FE">FE</option>
                                        </select>
                                    </div>

                                    {{-- PRODI --}}
                                    <div class="col-md-1">
                                        <select name="authors[0][prodi]" class="form-select prodi" required>
                                            <option value="">Prodi</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <button type="button" class="btn btn-danger removePencipta w-100">
                                            Hapus
                                        </button>
                                    </div>

                                </div>

                            </div>

                            <button type="button" class="btn btn-primary mt-2" id="addPencipta">
                                + Tambah Penulis
                            </button>

                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.publikasi-buku.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button class="btn btn-success">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @vite('resources/js/tim-pencipta.js')
@endsection
