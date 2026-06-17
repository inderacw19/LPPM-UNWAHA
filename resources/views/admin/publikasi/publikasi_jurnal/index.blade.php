@extends('layouts.admin')

@section('content')
    <div class="card shadow-sm border-0 admin-jurnal-card">

        {{-- HEADER --}}
        <div class="card-header bg-white py-3 admin-jurnal-header">
            <div class="header-flex">

                <div class="header-title">
                    <h4 class="mb-0 fw-bold">Pengajuan Bisyaroh Publikasi Jurnal</h4>
                    <small class="text-muted">Daftar pengajuan jurnal untuk verifikasi dan insentif</small>
                </div>

                <div class="header-actions">
                    <a href="{{ route('admin.publikasi-jurnal.create') }}" class="btn btn-primary btn-sm">
                        + Tambah Pengajuan
                    </a>

                    <a href="{{ route('admin.publikasi-jurnal.rekap') }}" class="btn btn-success btn-sm">
                        Rekapitulasi Data
                    </a>
                </div>

            </div>
        </div>

        <div class="card-body">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <b>Sukses!</b> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <b>Error!</b> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif


            {{-- SUMMARY --}}
            <div class="row g-3 mb-3 admin-jurnal-summary">

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 summary-box">
                        <div class="card-body">
                            <small class="text-muted">Total Pengajuan</small>
                            <h4 class="mb-0 fw-bold">{{ $data->total() }}</h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 summary-box">
                        <div class="card-body">
                            <small class="text-muted">Pending</small>
                            <h4 class="mb-0 fw-bold text-warning">
                                {{ $pendingCount }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 summary-box">
                        <div class="card-body">
                            <small class="text-muted">Eligible Insentif</small>
                            <h4 class="mb-0 fw-bold text-primary">
                                {{ $eligibleCount }}
                            </h4>
                        </div>
                    </div>
                </div>

            </div>


            {{-- TABLE --}}
            <div class="table-responsive admin-jurnal-table">
                <table class="table table-hover align-middle mb-0 admin-table">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Artikel</th>
                            <th>Penulis</th>
                            <th width="160">Jenis Publikasi</th>

                            <th width="260">Bisyaroh TA</th>
                            <th width="260">Insentif</th>

                            <th width="140">Status Terbit</th>
                            <th width="120">LoA</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $item)
                            @php
                                $eligibleJenis = [
                                    'Sinta 1',
                                    'Sinta 2',
                                    'Sinta 3',
                                    'Sinta 4',
                                    'Scopus Non Q',
                                    'Scopus Q1',
                                    'Scopus Q2',
                                    'Scopus Q3',
                                    'Scopus Q4',
                                ];

                                $isEligible = in_array($item->jenis_publikasi, $eligibleJenis);
                                $isTA = $item->jenis_luaran == 'TA';
                            @endphp

                            <tr>
                                <td class="fw-bold text-muted">
                                    {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                                </td>

                                {{-- ARTIKEL --}}
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->judul_artikel }}</div>
                                    <div class="text-muted small">{{ $item->nama_jurnal }}</div>

                                    <div class="small mt-2">
                                        @if ($isTA)
                                            <span class="badge bg-success">Luaran TA</span>
                                            <span class="text-muted ms-1">({{ $item->tahun_ta }})</span>
                                        @else
                                            <span class="badge bg-primary">Artikel Pribadi</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- PENULIS --}}
                                <td>
                                    @if ($item->authors && $item->authors->count() > 0)
                                        @foreach ($item->authors as $author)
                                            <div class="small penulis-item">
                                                <b>{{ $author->pivot->urutan_penulis }}.</b>
                                                {{ $author->nama }}
                                                <span class="text-muted">
                                                    ({{ $author->fakultas }} - {{ $author->prodi }})
                                                </span>
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- JENIS PUBLIKASI --}}
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $item->jenis_publikasi }}
                                    </span>
                                </td>

                                {{-- BISYAROH TA --}}
                                <td>
                                    @if ($isTA)
                                        <div class="mb-2">
                                            <span class="badge bg-success">Berhak</span>
                                        </div>

                                        <div class="small mb-1">
                                            <span class="text-muted">Status:</span>
                                            @if ($item->status_klaim_bisyaroh == 'dicairkan')
                                                <span class="badge bg-success">Dicairkan</span>
                                            @elseif($item->status_klaim_bisyaroh == 'proses')
                                                <span class="badge bg-warning text-dark">Proses</span>
                                            @elseif($item->status_klaim_bisyaroh == 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">Belum</span>
                                            @endif
                                        </div>

                                        <div class="small">
                                            <span class="text-muted">Tgl:</span>
                                            @if ($item->tanggal_pencairan_bisyaroh)
                                                <span class="fw-semibold">
                                                    {{ \Carbon\Carbon::parse($item->tanggal_pencairan_bisyaroh)->format('d-m-Y') }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-danger">Tidak</span>
                                    @endif
                                </td>

                                {{-- INSENTIF --}}
                                <td>
                                    @if ($isEligible)
                                        <div class="mb-2">
                                            <span class="badge bg-success">Eligible</span>
                                        </div>

                                        <div class="small mb-1">
                                            <span class="text-muted">Status:</span>
                                            @if ($item->status_klaim_insentif == 'dicairkan')
                                                <span class="badge bg-success">Dicairkan</span>
                                            @elseif($item->status_klaim_insentif == 'proses')
                                                <span class="badge bg-warning text-dark">Proses</span>
                                            @elseif($item->status_klaim_insentif == 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">Belum</span>
                                            @endif
                                        </div>

                                        <div class="small">
                                            <span class="text-muted">Tgl:</span>
                                            @if ($item->tanggal_pencairan_insentif)
                                                <span class="fw-semibold">
                                                    {{ \Carbon\Carbon::parse($item->tanggal_pencairan_insentif)->format('d-m-Y') }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-danger">Tidak Eligible</span>
                                    @endif
                                </td>

                                {{-- STATUS TERBIT --}}
                                <td>
                                    @if ($item->link_jurnal)
                                        <span class="badge bg-success">Terbit</span>
                                        <div class="small mt-2">
                                            <a href="{{ $item->link_jurnal }}" target="_blank" class="link-primary">
                                                Lihat Link
                                            </a>
                                        </div>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum</span>
                                    @endif
                                </td>

                                {{-- FILE LOA --}}
                                <td>
                                    @if ($item->file_loa)
                                        <a href="{{ asset('storage/' . $item->file_loa) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            Download
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="d-flex gap-2 flex-wrap admin-action-buttons">
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#modalEditKlaim{{ $item->id }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.publikasi-jurnal.destroy', $item->id) }}"
                                            method="POST" onsubmit="return confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Data pengajuan publikasi jurnal belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>


            {{-- PAGINATION --}}
            <div class="admin-pagination-wrapper mt-4">
                <div class="text-muted small">
                    Menampilkan {{ $data->count() }} dari {{ $data->total() }} data
                </div>

                <div>
                    {{ $data->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>


    {{-- MODAL DIPINDAHKAN KELUAR TABLE --}}
    @foreach ($data as $item)
        <div class="modal fade" id="modalEditKlaim{{ $item->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Klaim</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('admin.publikasi-jurnal.updateKlaim', $item->id) }}" method="POST">
                        @csrf

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Judul Artikel</label>
                                <input type="text" class="form-control" value="{{ $item->judul_artikel }}" readonly>
                            </div>

                            @php
                                $eligibleJenis = [
                                    'Sinta 1',
                                    'Sinta 2',
                                    'Sinta 3',
                                    'Sinta 4',
                                    'Scopus Non Q',
                                    'Scopus Q1',
                                    'Scopus Q2',
                                    'Scopus Q3',
                                    'Scopus Q4',
                                ];

                                $isEligible = in_array($item->jenis_publikasi, $eligibleJenis);
                                $isTA = $item->jenis_luaran == 'TA';
                            @endphp

                            @if ($isTA)
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Status Klaim Bisyaroh TA</label>
                                    <select name="status_klaim_bisyaroh" class="form-select" required>
                                        <option value="belum"
                                            {{ $item->status_klaim_bisyaroh == 'belum' ? 'selected' : '' }}>Belum</option>
                                        <option value="proses"
                                            {{ $item->status_klaim_bisyaroh == 'proses' ? 'selected' : '' }}>Proses
                                        </option>
                                        <option value="dicairkan"
                                            {{ $item->status_klaim_bisyaroh == 'dicairkan' ? 'selected' : '' }}>Dicairkan
                                        </option>
                                        <option value="ditolak"
                                            {{ $item->status_klaim_bisyaroh == 'ditolak' ? 'selected' : '' }}>Ditolak
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal Pencairan Bisyaroh</label>
                                    <input type="date" name="tanggal_pencairan_bisyaroh" class="form-control"
                                        value="{{ $item->tanggal_pencairan_bisyaroh }}">
                                </div>

                                <hr>
                            @endif

                            @if ($isEligible)
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Status Klaim Insentif</label>
                                    <select name="status_klaim_insentif" class="form-select" required>
                                        <option value="belum"
                                            {{ $item->status_klaim_insentif == 'belum' ? 'selected' : '' }}>Belum</option>
                                        <option value="proses"
                                            {{ $item->status_klaim_insentif == 'proses' ? 'selected' : '' }}>Proses
                                        </option>
                                        <option value="dicairkan"
                                            {{ $item->status_klaim_insentif == 'dicairkan' ? 'selected' : '' }}>Dicairkan
                                        </option>
                                        <option value="ditolak"
                                            {{ $item->status_klaim_insentif == 'ditolak' ? 'selected' : '' }}>Ditolak
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal Pencairan Insentif</label>
                                    <input type="date" name="tanggal_pencairan_insentif" class="form-control"
                                        value="{{ $item->tanggal_pencairan_insentif }}">
                                </div>
                            @else
                                <div class="alert alert-warning small">
                                    Artikel ini tidak eligible untuk insentif.
                                </div>
                            @endif

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endforeach

    <script>
        function confirmDelete(e) {
            e.preventDefault()

            if (confirm("Apakah Anda yakin ingin menghapus data pengajuan jurnal ini?")) {
                e.target.submit()
            }

            return false
        }
    </script>
@endsection
