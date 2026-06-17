@extends('layouts.admin')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@section('content')
    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Manajemen Data Dosen</h3>
                <p class="text-muted mb-0">Kelola data dosen, filter, statistik dan pencarian data.</p>
            </div>

            <a href="/admin/dosen/create" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Dosen
            </a>
        </div>

        {{-- CARD UTAMA --}}
        <div class="card border-0 shadow-sm rounded-4">

            {{-- FILTER --}}
            <div class="card-body border-bottom">

                <form method="GET" action="{{ url()->current() }}" class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fakultas</label>
                        <select name="fakultas" class="form-select">
                            <option value="">Semua Fakultas</option>

                            @foreach ($fakultas as $f)
                                <option value="{{ $f }}" {{ request('fakultas') == $f ? 'selected' : '' }}>
                                    {{ $f }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Program Studi</label>
                        <select name="prodi" class="form-select">
                            <option value="">Semua Prodi</option>

                            @foreach ($prodi as $p)
                                <option value="{{ $p }}" {{ request('prodi') == $p ? 'selected' : '' }}>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary me-2">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>

                        <a href="{{ url()->current() }}" class="btn btn-light border">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            {{-- SORT FUNCTION --}}
            @php
                function sort_link($column, $label)
                {
                    $direction = request('direction') == 'asc' ? 'desc' : 'asc';

                    $url = request()->fullUrlWithQuery([
                        'sort' => $column,
                        'direction' => $direction,
                    ]);

                    $icon = '⇅';

                    if (request('sort') == $column) {
                        $icon = request('direction') == 'asc' ? '↑' : '↓';
                    }

                    return "<a href='$url' class='text-white text-decoration-none'>$label $icon</a>";
                }
            @endphp

            {{-- CONTENT --}}
            <div class="card-body">

                {{-- STATISTIK --}}
                <div class="row g-4 mb-4">

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-header bg-success text-white rounded-top-4 fw-semibold">
                                Grafik Jumlah Dosen per Fakultas
                            </div>
                            <div class="card-body">
                                <canvas id="chartFakultas" height="120"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h6 class="text-muted">Total Data Dosen</h6>
                                <h1 class="fw-bold text-primary">{{ $dosen->total() }}</h1>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- TABLE --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-dark text-center">
                            <tr>
                                <th width="60">No</th>
                                <th>{!! sort_link('nama', 'Nama') !!}</th>
                                <th>{!! sort_link('nidn', 'NIDN') !!}</th>
                                <th>{!! sort_link('fakultas', 'Fakultas') !!}</th>
                                <th>{!! sort_link('prodi', 'Prodi') !!}</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($dosen as $d)
                                <tr>

                                    <td class="text-center">
                                        {{ ($dosen->currentPage() - 1) * $dosen->perPage() + $loop->iteration }}
                                    </td>

                                    <td class="fw-semibold">{{ $d->nama }}</td>
                                    <td>{{ $d->nidn }}</td>
                                    <td>{{ $d->fakultas }}</td>
                                    <td>{{ $d->prodi }}</td>

                                    <td class="text-center">

                                        <form action="/admin/dosen/{{ $d->id }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Tidak ada data dosen ditemukan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $dosen->withQueryString()->links() }}
                </div>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const fakultasLabels = @json($grafikFakultas->keys());
            const fakultasData = @json($grafikFakultas->values());

            new Chart(document.getElementById('chartFakultas'), {
                type: 'bar',
                data: {
                    labels: fakultasLabels,
                    datasets: [{
                        label: 'Jumlah Dosen',
                        data: fakultasData,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

        });
    </script>
@endsection
