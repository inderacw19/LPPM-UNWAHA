@extends('layouts.admin')

@section('content')
    <div class="card shadow-sm research-card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Publikasi Buku</h4>

            <div class="d-flex gap-2">
                {{-- BUTTON IMPORT --}}
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
                    📥 Import Excel
                </button>

                {{-- BUTTON TAMBAH --}}
                <a href="{{ route('admin.publikasi-buku.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Publikasi
                </a>
            </div>
        </div>

        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('admin.publikasi-buku.index') }}">
                <div class="row g-2 align-items-center mb-3">

                    {{-- TAHUN --}}
                    <div class="col-md-2">
                        <select name="tahun" class="form-select">
                            <option value="">Tahun</option>
                            @foreach ($tahunList as $t)
                                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>
                                    {{ $t }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FAKULTAS --}}
                    <div class="col-md-3">
                        <select name="fakultas" id="filterFakultas" class="form-select">
                            <option value="">Fakultas</option>
                            @foreach ($fakultasList as $f)
                                <option value="{{ $f }}" {{ request('fakultas') == $f ? 'selected' : '' }}>
                                    {{ $f }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SEARCH --}}
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari judul atau nama penulis..." value="{{ request('search') }}">
                    </div>

                    {{-- BUTTON --}}
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-secondary w-50">
                            🔍
                        </button>

                        <a href="{{ route('admin.publikasi-buku.index') }}" class="btn btn-danger w-50">
                            Reset
                        </a>
                    </div>

                </div>
            </form>


            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="toast-container position-fixed top-0 end-0 p-3">
                    <div class="toast show align-items-center text-bg-success border-0">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="toast-container position-fixed top-0 end-0 p-3">
                    <div class="toast show align-items-center text-bg-danger border-0">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('error') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                </div>
            @endif


            {{-- GRAFIK --}}
            <div class="row chart-wrapper">
                <div class="col-md-12">
                    <div class="card shadow-sm chart-card">
                        <div class="card-header bg-success text-white">
                            Grafik Jumlah Publikasi per Tahun
                        </div>

                        <div class="card-body" style="height: 300px;">
                            <canvas id="chartTahun"></canvas>
                        </div>
                    </div>
                </div>
            </div>


            {{-- TABEL --}}
            <div class="table-responsive mt-4">

                <table class="table table-hover research-table">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Alamat</th>
                            <th>NIK</th>
                            <th>No HP</th>
                            <th width="180">ISBN (Editable)</th>
                            <th width="80">Tahun</th>
                            <th width="170">Aksi</th>
                            <th width="120">File</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($data as $item)
                            <tr>

                                {{-- NO --}}
                                <td>
                                    {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                                </td>

                                {{-- JUDUL --}}
                                <td>{{ $item->judul }}</td>

                                {{-- PENULIS (SEMUA) --}}
                                <td>
                                    @if ($item->authors->count() > 0)
                                        <ul class="mb-0 ps-3">
                                            @foreach ($item->authors as $a)
                                                <li>{{ $a->nama }} ({{ $a->fakultas }} - {{ $a->prodi }})</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- AMBIL PENULIS UTAMA --}}
                                @php
                                    $utama = $item->authors->firstWhere('pivot.is_utama', 1);
                                @endphp

                                {{-- ALAMAT (PENULIS UTAMA SAJA) --}}
                                <td>
                                    {{ $utama?->pivot?->alamat ?? '-' }}
                                </td>

                                {{-- NIK (PENULIS UTAMA SAJA) --}}
                                <td>
                                    {{ $utama?->pivot?->nik ?? '-' }}
                                </td>

                                {{-- NO HP (PENULIS UTAMA SAJA) --}}
                                <td>
                                    {{ $utama?->pivot?->no_hp ?? '-' }}
                                </td>
                                {{-- ISBN + STATUS FORM --}}
                                <td>
                                    <form action="{{ route('admin.publikasi-buku.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <input type="text" name="isbn" value="{{ $item->isbn }}"
                                            class="form-control form-control-sm">
                                </td>

                                {{-- TAHUN --}}
                                <td>{{ $item->tahun }}</td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="d-flex flex-column gap-1">

                                        {{-- STATUS --}}
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="Process" {{ $item->status == 'Process' ? 'selected' : '' }}>
                                                Process
                                            </option>
                                            <option value="Granted" {{ $item->status == 'Granted' ? 'selected' : '' }}>
                                                Granted
                                            </option>
                                        </select>

                                        <div class="d-flex gap-1 flex-wrap">

                                            {{-- SIMPAN --}}
                                            <button class="btn btn-sm btn-success">
                                                Simpan
                                            </button>
                                            </form>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('admin.publikasi-buku.destroy', $item->id) }}"
                                                method="POST" onsubmit="return confirmDelete(event)">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                </td>

                                {{-- FILE --}}
                                <td>
                                    @if ($item->file_buku)
                                        <a href="{{ asset('storage/' . $item->file_buku) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            📄 Lihat
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    Data publikasi buku belum tersedia
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Total Data : {{ $data->total() }}
                </div>

                {{ $data->links() }}
            </div>

        </div>

    </div>


    {{-- MODAL IMPORT --}}
    <div class="modal fade" id="modalImport" tabindex="-1" aria-labelledby="modalImportLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.publikasi-buku.import') }}" method="POST" enctype="multipart/form-data"
                class="modal-content">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="modalImportLabel">Import Data Publikasi Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Upload File Excel</label>
                    <input type="file" name="file" class="form-control" required accept=".xls,.xlsx,.csv">

                    <small class="text-muted">
                        Format file: xls / xlsx / csv
                    </small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        Import
                    </button>
                </div>

            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function confirmDelete(e) {
            e.preventDefault()

            if (confirm("Apakah Anda yakin ingin menghapus data publikasi buku ini?")) {
                e.target.submit()
            }

            return false
        }

        // DATA CHART DARI CONTROLLER
        const dataTahun = @json($chartData['tahun'] ?? []);

        // WARNA
        const colors = [
            'rgba(255,99,132,0.7)',
            'rgba(54,162,235,0.7)',
            'rgba(255,206,86,0.7)',
            'rgba(75,192,192,0.7)',
            'rgba(153,102,255,0.7)',
            'rgba(255,159,64,0.7)',
            'rgba(199,199,199,0.7)'
        ];

        // GRAFIK TAHUN
        new Chart(document.getElementById('chartTahun'), {

            type: 'bar',

            data: {
                labels: Object.keys(dataTahun),

                datasets: [{
                    label: 'Jumlah Publikasi',
                    data: Object.values(dataTahun),

                    backgroundColor: Object.values(dataTahun).map((_, i) => colors[i % colors.length]),

                    borderColor: Object.values(dataTahun).map((_, i) =>
                        colors[i % colors.length].replace('0.7', '1')
                    ),

                    borderWidth: 1
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }

        });
    </script>
@endsection
