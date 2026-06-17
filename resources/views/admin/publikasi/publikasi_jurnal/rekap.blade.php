@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-3 overflow-hidden">

        {{-- HEADER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h3 class="fw-bold mb-1 text-dark">Rekap Tanggal 29</h3>
                        <div class="text-muted">
                            Rekap pencairan Bisyaroh & Insentif Dosen
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-light text-dark border px-3 py-2">
                            Update: {{ now()->format('d M Y') }}
                        </span>

                        <a href="{{ route('admin.publikasi-jurnal.index') }}" class="btn btn-success btn-sm">
                            ← Kembali
                        </a>
                    </div>
                </div>

            </div>
        </div>

        {{-- SUMMARY --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <small class="text-muted d-block mb-2">Siap Cair Bisyaroh</small>
                        <h2 class="fw-bold text-success mb-0">
                            {{ $bisyaroh->count() }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <small class="text-muted d-block mb-2">Siap Cair Insentif</small>
                        <h2 class="fw-bold text-primary mb-0">
                            {{ $insentif->count() }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                <ul class="nav nav-pills mb-4 gap-2 flex-wrap">
                    <li class="nav-item">
                        <button class="nav-link active px-4" data-bs-toggle="tab" data-bs-target="#bisyaroh">
                            Bisyaroh
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#insentif">
                            Insentif
                        </button>
                    </li>
                </ul>

                <div class="tab-content">

                    {{-- BISYAROH --}}
                    <div class="tab-pane fade show active" id="bisyaroh">

                        <div class="table-responsive rounded-4 border">
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Nama Dosen</th>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Publikasi</th>
                                        <th width="120">Luaran</th>
                                        <th width="140">Status</th>
                                        <th width="320">Aksi Klaim</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($bisyaroh as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td class="fw-semibold">
                                                {{ $item->dosen->nama ?? '-' }}
                                                <div class="small text-muted">
                                                    NIDN: {{ $item->dosen->nidn ?? '-' }}
                                                </div>
                                            </td>

                                            <td>{{ $item->nama_mahasiswa }}</td>
                                            <td>{{ $item->jenis_publikasi }}</td>

                                            <td>
                                                <span class="badge bg-success px-3 py-2">
                                                    {{ $item->jenis_luaran }}
                                                </span>
                                            </td>

                                            <td>
                                                @if ($item->status_klaim_bisyaroh == 'dicairkan')
                                                    <span class="badge bg-success">Dicairkan</span>
                                                @elseif($item->status_klaim_bisyaroh == 'proses')
                                                    <span class="badge bg-warning text-dark">Proses</span>
                                                @elseif($item->status_klaim_bisyaroh == 'ditolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-secondary">Belum</span>
                                                @endif
                                            </td>

                                            <td>
                                                <form action="{{ route('admin.publikasi-jurnal.klaimRekap', $item->id) }}"
                                                    method="POST" class="d-flex gap-2 flex-wrap">
                                                    @csrf

                                                    <select name="status_klaim_bisyaroh"
                                                        class="form-select form-select-sm w-auto" required>
                                                        <option value="belum"
                                                            {{ $item->status_klaim_bisyaroh == 'belum' ? 'selected' : '' }}>
                                                            Belum</option>
                                                        <option value="proses"
                                                            {{ $item->status_klaim_bisyaroh == 'proses' ? 'selected' : '' }}>
                                                            Proses</option>
                                                        <option value="dicairkan"
                                                            {{ $item->status_klaim_bisyaroh == 'dicairkan' ? 'selected' : '' }}>
                                                            Dicairkan</option>
                                                        <option value="ditolak"
                                                            {{ $item->status_klaim_bisyaroh == 'ditolak' ? 'selected' : '' }}>
                                                            Ditolak</option>
                                                    </select>

                                                    <input type="date" name="tanggal_pencairan_bisyaroh"
                                                        class="form-control form-control-sm w-auto"
                                                        value="{{ $item->tanggal_pencairan_bisyaroh }}">

                                                    <button class="btn btn-sm btn-success">
                                                        Simpan
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                Tidak ada data bisyaroh
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                    {{-- INSENTIF --}}
                    <div class="tab-pane fade" id="insentif">

                        <div class="table-responsive rounded-4 border">
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Nama Dosen</th>
                                        <th>Jenis Publikasi</th>
                                        <th width="120">Luaran</th>
                                        <th width="140">Status</th>
                                        <th width="320">Aksi Klaim</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($insentif as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td class="fw-semibold">
                                                {{ $item->dosen->nama ?? '-' }}
                                                <div class="small text-muted">
                                                    NIDN: {{ $item->dosen->nidn ?? '-' }}
                                                </div>
                                            </td>

                                            <td>{{ $item->jenis_publikasi }}</td>

                                            <td>
                                                <span class="badge bg-primary px-3 py-2">
                                                    {{ $item->jenis_luaran }}
                                                </span>
                                            </td>

                                            <td>
                                                @if ($item->status_klaim_insentif == 'dicairkan')
                                                    <span class="badge bg-success">Dicairkan</span>
                                                @elseif($item->status_klaim_insentif == 'proses')
                                                    <span class="badge bg-warning text-dark">Proses</span>
                                                @elseif($item->status_klaim_insentif == 'ditolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-secondary">Belum</span>
                                                @endif
                                            </td>

                                            <td>
                                                <form action="{{ route('admin.publikasi-jurnal.klaimRekap', $item->id) }}"
                                                    method="POST" class="d-flex gap-2 flex-wrap">
                                                    @csrf

                                                    <select name="status_klaim_insentif"
                                                        class="form-select form-select-sm w-auto" required>
                                                        <option value="belum"
                                                            {{ $item->status_klaim_insentif == 'belum' ? 'selected' : '' }}>
                                                            Belum</option>
                                                        <option value="proses"
                                                            {{ $item->status_klaim_insentif == 'proses' ? 'selected' : '' }}>
                                                            Proses</option>
                                                        <option value="dicairkan"
                                                            {{ $item->status_klaim_insentif == 'dicairkan' ? 'selected' : '' }}>
                                                            Dicairkan</option>
                                                        <option value="ditolak"
                                                            {{ $item->status_klaim_insentif == 'ditolak' ? 'selected' : '' }}>
                                                            Ditolak</option>
                                                    </select>

                                                    <input type="date" name="tanggal_pencairan_insentif"
                                                        class="form-control form-control-sm w-auto"
                                                        value="{{ $item->tanggal_pencairan_insentif }}">

                                                    <button class="btn btn-sm btn-primary">
                                                        Simpan
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                Tidak ada data insentif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection
