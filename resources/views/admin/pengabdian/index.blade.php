@extends('layouts.admin')

@section('content')
    <div class="card shadow-sm research-card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Pengabdian</h4>

            <a href="{{ route('admin.pengabdian.create') }}" class="btn btn-primary btn-sm">
                + Tambah Pengabdian
            </a>
        </div>

        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('admin.pengabdian.index') }}">

                <div class="row g-2 research-filter">

                    <div class="col-md-2">
                        <select name="tahun" class="form-control">
                            <option value="">Tahun</option>
                            @for ($t = date('Y'); $t >= 2015; $t--)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="skema" class="form-control">
                            <option value="">Skema</option>
                            <option>PFR</option>
                            <option>PDP</option>
                            <option>PKM</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="fakultas" class="form-control">
                            <option value="">Fakultas</option>
                            <option>FT</option>
                            <option>FEB</option>
                            <option>FISIP</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="sumber_dana" class="form-control">
                            <option value="">Sumber Dana</option>
                            <option>Internal</option>
                            <option>Eksternal</option>
                            <option>Hibah</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-secondary w-100">
                            🔍 Cari
                        </button>
                    </div>

                </div>

            </form>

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

            {{-- TABEL --}}
            <div class="table-responsive mt-4">

                <table class="table table-hover research-table">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Judul Pengabdian</th>
                            <th>Tim Pengabdian</th>
                            <th width="90">Tahun</th>
                            <th width="120">Skema</th>
                            <th width="150">Sumber Dana</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pengabdian as $p)
                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td class="research-title">
                                    {{ $p->judul }}
                                </td>

                                <td>

                                    @if ($p->tim_peneliti)
                                        <strong>{{ $p->tim_peneliti[0]['nama'] ?? '-' }}</strong>

                                        @if (count($p->tim_peneliti) > 1)
                                            <br>
                                            <small class="text-muted">
                                                + {{ count($p->tim_peneliti) - 1 }} anggota
                                            </small>
                                        @endif
                                    @endif

                                </td>

                                <td>
                                    <span class="badge badge-year">
                                        {{ $p->tahun }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-skema">
                                        {{ $p->skema }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-dana">
                                        {{ $p->sumber_dana }}
                                    </span>
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a href="{{ route('admin.pengabdian.show', $p->id) }}"
                                            class="btn btn-sm btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.pengabdian.edit', $p->id) }}" class="btn btn-sm btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.pengabdian.destroy', $p->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-delete">
                                                Delete
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data pengabdian belum tersedia
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="text-muted">
                    Total Data : {{ $pengabdian->total() }}
                </div>

                {{ $pengabdian->links() }}

            </div>

        </div>

    </div>

    <script>
        function confirmDelete(e) {

            e.preventDefault()

            if (confirm("Apakah Anda yakin ingin menghapus data pengabdian ini?")) {
                e.target.submit()
            }

            return false
        }
    </script>
@endsection
