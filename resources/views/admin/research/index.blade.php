@extends('layouts.admin')

@section('content')

    <div class="card shadow-sm research-card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Penelitian</h4>

            <a href="{{ route('admin.research.create') }}" class="btn btn-primary btn-sm">
                + Tambah Penelitian
            </a>
        </div>


        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('admin.research.index') }}">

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
                            <th>Judul Penelitian</th>
                            <th>Tim Peneliti</th>
                            <th width="90">Tahun</th>
                            <th width="120">Skema</th>
                            <th width="150">Sumber Dana</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($researches as $r)
                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td class="research-title">
                                    {{ $r->judul }}
                                </td>

                                <td>
                                    @php
                                        $tim = $r->tim_peneliti;

                                        if (is_string($tim)) {
                                            $tim = json_decode($tim, true);
                                        }

                                        if (!is_array($tim)) {
                                            $tim = [];
                                        }
                                    @endphp

                                    @if (count($tim) > 0)
                                        <strong>{{ $tim[0]['nama'] ?? '-' }}</strong>

                                        @if (count($tim) > 1)
                                            <br>
                                            <small class="text-muted">
                                                + {{ count($tim) - 1 }} anggota
                                            </small>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif

                                </td>

                                <td>
                                    <span class="badge badge-year">
                                        {{ $r->tahun }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-skema">
                                        {{ $r->skema }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-dana">
                                        {{ $r->sumber_dana }}
                                    </span>
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a href="{{ route('admin.research.show', $r->id) }}" class="btn btn-sm btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.research.edit', $r->id) }}" class="btn btn-sm btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.research.destroy', $r->id) }}" method="POST"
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
                                    Data penelitian belum tersedia
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="text-muted">
                    Total Data : {{ $researches->total() }}
                </div>

                {{ $researches->links() }}

            </div>

        </div>

    </div>

    <script>
        function confirmDelete(e) {

            e.preventDefault()

            if (confirm("Apakah Anda yakin ingin menghapus data penelitian ini?")) {

                e.target.submit()

            }

            return false
        }
    </script>

@endsection
