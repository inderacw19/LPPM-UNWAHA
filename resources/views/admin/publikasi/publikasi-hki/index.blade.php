@extends('layouts.admin')

@section('content')
    <div class="card shadow-sm research-card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Publikasi HKI</h4>

            <a href="{{ route('admin.publikasi-hki.create') }}" class="btn btn-primary btn-sm">
                + Tambah Publikasi
            </a>
        </div>

        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('admin.publikasi-hki.index') }}">

                <div class="row g-2 align-items-center mb-3">

                    {{-- TAHUN --}}
                    <div class="col-md-2">
                        <select name="tahun" class="form-select">
                            <option value="">Tahun</option>
                            @for ($t = date('Y'); $t >= 2015; $t--)
                                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>
                                    {{ $t }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- JENIS hki --}}
                    <div class="col-md-2">
                        <select name="jenis_hki" class="form-select">
                            <option value="">Jenis hki</option>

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

                    {{-- FAKULTAS --}}
                    <div class="col-md-2">
                        <select name="fakultas" id="filterFakultas" class="form-select">
                            <option value="">Fakultas</option>
                            <option value="PAI">Fakultas Agama Islam</option>
                            <option value="FTI">Fakultas Teknologi Informasi</option>
                            <option value="PERTANIAN">Fakultas Pertanian</option>
                            <option value="FIP">Fakultas Ilmu Pendidikan</option>
                            <option value="EKONOMI">Fakultas Ekonomi</option>
                        </select>
                    </div>

                    {{-- PRODI --}}
                    <div class="col-md-2">
                        <select name="prodi" id="filterProdi" class="form-select">
                            <option value="">Prodi</option>
                        </select>
                    </div>

                    {{-- SEARCH --}}
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Cari judul atau nama hki..."
                            value="{{ request('search') }}">
                    </div>

                    {{-- BUTTON --}}
                    <div class="col-md-1">
                        <button class="btn btn-secondary w-100">
                            🔍
                        </button>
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


            {{-- GRAFIK --}}
            <div class="row chart-wrapper">

                <div class="col-md-12">
                    <div class="card shadow-sm chart-card">
                        <div class="card-header bg-success text-white">
                            Grafik Jumlah Publikasi per Tahun
                        </div>

                        <div class="card-body">
                            <canvas id="chartTahun"></canvas>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Import Excel --}}
            <form action="{{ route('admin.publikasi-hki.import') }}" method="POST" enctype="multipart/form-data"
                class="d-flex gap-2 mb-3">
                @csrf

                <input type="file" name="file" class="form-control form-control-sm" required>

                <button class="btn btn-success btn-sm">
                    Import Excel
                </button>
            </form>
            {{-- TABEL --}}
            <div class="table-responsive mt-4">

                <table class="table table-hover research-table">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Judul hki</th>
                            <th>Pencipta</th>
                            <th>No HKI</th>
                            <th width="100">Tahun</th>
                            <th width="150">Kota Pengumuman</th>
                            <th width="160">Aksi</th>
                            <th width="180">File</th>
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
                                <td> {{ $item->module->judul ?? '-' }}</td>

                                {{-- PENCIPTA --}}
                                <td>
                                    @forelse ($item->authors->sortBy('urutan') as $i => $a)
                                        @php
                                            $nama =
                                                $a->author_type === 'dosen'
                                                    ? $a->dosen->nama ?? '-'
                                                    : $a->nama_manual ?? ($a->nama ?? '-');

                                            $fakultas =
                                                $a->author_type === 'dosen'
                                                    ? $a->dosen->fakultas ?? '-'
                                                    : $a->fakultas ?? '-';

                                            $prodi =
                                                $a->author_type === 'dosen'
                                                    ? $a->dosen->prodi ?? '-'
                                                    : $a->prodi ?? '-';
                                        @endphp

                                        <div class="mb-2">
                                            <strong>{{ $i + 1 }}. {{ $nama }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Fakultas: {{ $fakultas }} - {{ $prodi }}
                                            </small>
                                        </div>

                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>

                                {{-- NO HKI --}}
                                <td>
                                    <form action="{{ route('admin.publikasi-hki.update', $item->id) }}" method="POST"
                                        class="d-flex gap-1">
                                        @csrf
                                        @method('PUT')

                                        <input type="text" name="nomor" value="{{ $item->module->nomor ?? '' }}"
                                            class="form-control form-control-sm">
                                </td>

                                {{-- TAHUN --}}
                                <td>{{ $item->tahun ?? '-' }}</td>

                                {{-- KOTA --}}
                                <td>{{ $item->module->kota_pengumuman ?? '-' }}</td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="d-flex flex-column gap-1">

                                        <select name="status" class="form-select form-select-sm">
                                            <option value="Process" {{ $item->status == 'Process' ? 'selected' : '' }}>
                                                Process
                                            </option>
                                            <option value="Granted" {{ $item->status == 'Granted' ? 'selected' : '' }}>
                                                Granted
                                            </option>
                                        </select>

                                        <div class="d-flex gap-1 flex-wrap">
                                            <button class="btn btn-sm btn-success">
                                                Simpan
                                            </button>
                                            </form>


                                            <form action="{{ route('admin.publikasi-hki.destroy', $item->id) }}"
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
                                    <div class="d-flex flex-column gap-1">

                                        @if ($item->module?->file_ciptaan)
                                            <a href="{{ asset('storage/' . $item->module->file_ciptaan) }}"
                                                target="_blank">
                                                📄 Ciptaan
                                            </a>
                                        @endif

                                        @if ($item->module?->file_ktp)
                                            <a href="{{ asset('storage/' . $item->module->file_ktp) }}" target="_blank">
                                                🪪 KTP
                                            </a>
                                        @endif

                                        @if ($item->module?->file_ttd)
                                            <a href="{{ asset('storage/' . $item->module->file_ttd) }}" target="_blank">
                                                ✍️ TTD
                                            </a>
                                        @endif

                                        @if (!$item->module?->file_ciptaan && !$item->module?->file_ktp && !$item->module?->file_ttd)
                                            <span class="text-muted">Tidak ada file</span>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data publikasi hki belum tersedia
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


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function confirmDelete(e) {
            e.preventDefault()

            if (confirm("Apakah Anda yakin ingin menghapus data publikasi hki ini?")) {
                e.target.submit()
            }

            return false
        }


        // DATA DARI CONTROLLER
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

        const prodiData = {
            PAI: ["Pendidikan Agama Islam", "Pendidikan Bahasa Arab", "Ekonomi Syariah"],
            FTI: ["Sistem Informasi", "Informatika"],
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
            EKONOMI: ["Manajemen"]
        };

        document.getElementById('filterFakultas').addEventListener('change', function() {

            let fakultas = this.value
            let prodi = document.getElementById('filterProdi')

            prodi.innerHTML = '<option value="">Prodi</option>'

            if (prodiData[fakultas]) {

                prodiData[fakultas].forEach(function(item) {

                    let option = document.createElement('option')
                    option.value = item
                    option.text = item

                    prodi.appendChild(option)

                })

            }

        })
    </script>
@endsection
