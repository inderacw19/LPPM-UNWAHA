@extends('layouts.admin')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Data HKI</h5>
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

                <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="module_type" value="hki">

                    <div class="row g-3">

                        {{-- JUDUL --}}
                        <div class="col-md-12">
                            <label>Judul HKI</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>

                        {{-- JENIS --}}
                        <div class="col-md-4">
                            <label>Jenis</label>
                            <select name="jenis" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="Paten">Paten</option>
                                <option value="Hak Cipta">Hak Cipta</option>
                            </select>
                        </div>

                        {{-- NOMOR --}}
                        <div class="col-md-4">
                            <label>Nomor HKI</label>
                            <input type="text" name="nomor" class="form-control">
                        </div>

                        {{-- URAIAN --}}
                        <div class="col-md-4">
                            <label>Uraian</label>
                            <input type="text" name="uraian" class="form-control">
                        </div>

                        {{-- TANGGAL PENGUMUMAN --}}
                        <div class="col-md-6">
                            <label>Tanggal Pengumuman</label>
                            <input type="date" name="tanggal_pengumuman" class="form-control">
                        </div>

                        {{-- KOTA --}}
                        <div class="col-md-6">
                            <label>Kota Pengumuman</label>
                            <input type="text" name="kota_pengumuman" class="form-control">
                        </div>

                        {{-- FILE UPLOAD --}}
                        <div class="col-md-6">
                            <label>File Ciptaan</label>
                            <input type="file" name="file_ciptaan" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>KTP</label>
                            <input type="file" name="file_ktp" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>Tanda Tangan</label>
                            <input type="file" name="file_ttd" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>Sertifikat</label>
                            <input type="file" name="file_sertifikat" class="form-control">
                        </div>

                    </div>

                    <hr>

                    {{-- AUTHORS UNIVERSAL --}}
                    <h5>Tim Pencipta (Dosen)</h5>

                    <div id="authors-container">

                        <div class="row mb-2 author-item">

                            <div class="col-md-5">
                                <select name="authors[0][dosen_id]" class="form-control" required>
                                    <option value="">Pilih Dosen</option>
                                    @foreach ($dosens ?? [] as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select name="authors[0][role]" class="form-control">
                                    <option value="ketua">Ketua</option>
                                    <option value="anggota">Anggota</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <input type="number" name="authors[0][urutan]" class="form-control" value="1">
                            </div>

                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger removeAuthor">Hapus</button>
                            </div>

                        </div>

                    </div>

                    <button type="button" id="addAuthor" class="btn btn-secondary btn-sm mt-2">
                        + Tambah Dosen
                    </button>

                    <hr>

                    <button type="submit" class="btn btn-success">
                        Simpan HKI
                    </button>

                </form>

            </div>
        </div>
    </div>
@endsection
