@extends('layouts.admin')

@section('content')
    <div class="container mt-4">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    <i class="bi bi-journal-text me-2"></i>
                    Detail Penelitian
                </h5>

                <a href="{{ route('admin.pengabdian.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

            </div>

            <div class="card-body">

                {{-- JUDUL --}}
                <div class="mb-4">

                    <h4 class="fw-bold">{{ $pengabdian->judul }}</h4>

                    <span class="badge bg-success">
                        Tahun {{ $pengabdian->tahun }}
                    </span>

                </div>

                <hr>

                <div class="row g-4">

                    {{-- INFORMASI PENELITIAN --}}
                    <div class="col-md-6">

                        <div class="card border-0 bg-light h-100">
                            <div class="card-body">

                                <h6 class="text-muted mb-3">
                                    <i class="bi bi-info-circle"></i> Informasi Penelitian
                                </h6>

                                <p>
                                    <strong><i class="bi bi-people"></i> Tim Peneliti</strong>
                                </p>

                                @if ($pengabdian->tim_peneliti)
                                    <ul class="list-group list-group-flush">

                                        @foreach ($pengabdian->tim_peneliti as $anggota)
                                            <li class="list-group-item">

                                                <strong>{{ $anggota['nama'] }}</strong><br>

                                                <small class="text-muted">
                                                    {{ $anggota['fakultas'] }} - {{ $anggota['prodi'] }}
                                                </small>

                                            </li>
                                        @endforeach

                                    </ul>
                                @else
                                    <span class="text-muted">Belum ada data tim peneliti</span>
                                @endif

                                {{-- <p>
                                    <strong><i class="bi bi-building"></i> Fakultas</strong><br>
                                    {{ $research->fakultas }}
                                </p>

                                <p>
                                    <strong><i class="bi bi-mortarboard"></i> Program Studi</strong><br>
                                    {{ $research->prodi }}
                                </p> --}}

                                <p>
                                    <strong><i class="bi bi-diagram-3"></i> Skema</strong><br>
                                    <span class="badge bg-secondary">
                                        {{ $pengabdian->skema }}
                                    </span>
                                </p>

                                <p>
                                    <strong><i class="bi bi-cash-stack"></i> Sumber Dana</strong><br>
                                    {{ $pengabdian->sumber_dana }}
                                </p>

                                <p>
                                    <strong><i class="bi bi-currency-dollar"></i> Jumlah Pendanaan</strong><br>
                                    Rp {{ number_format($pengabdian->jumlah_pendanaan, 0, ',', '.') }}
                                </p>

                            </div>
                        </div>

                    </div>


                    {{-- DOKUMEN DAN LUARAN --}}
                    <div class="col-md-6">

                        <div class="card border-0 bg-light h-100">
                            <div class="card-body">

                                <h6 class="text-muted mb-3">
                                    <i class="bi bi-file-earmark-text"></i> Dokumen & Luaran
                                </h6>

                                <p>
                                    <strong>Output / Luaran Penelitian</strong><br>
                                    @if ($pengabdian->luaran)
                                        <span class="badge bg-info text-dark">
                                            {{ $pengabdian->luaran }}
                                        </span>
                                    @else
                                        <span class="text-muted">Belum ada data</span>
                                    @endif
                                </p>

                                <p>
                                    <strong>Link Luaran</strong><br>

                                    @if ($pengabdian->link_luaran)
                                        <a href="{{ $pengabdian->link_luaran }}" target="_blank"
                                            class="btn btn-sm btn-success">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                            Buka Link
                                        </a>
                                    @else
                                        <span class="text-muted">Belum tersedia</span>
                                    @endif

                                </p>

                                <hr>

                                <h6 class="text-muted mb-2">
                                    <i class="bi bi-file-earmark-arrow-down"></i>
                                    Laporan Akhir
                                </h6>

                                @if ($pengabdian->laporan_akhir)
                                    <a href="{{ asset('storage/' . $pengabdian->laporan_akhir) }}" class="btn btn-primary">

                                        <i class="bi bi-download"></i>
                                        Download Laporan

                                    </a>
                                @else
                                    <div class="alert alert-warning mb-0">
                                        Belum ada file laporan
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection
