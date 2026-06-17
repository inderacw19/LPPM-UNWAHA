@extends('frontend.layout.app')

@section('content')

    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-dosen">

            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white-800 mb-4">
                    Direktori Dosen
                </h1>

                <p class="text-white-600 text-lg max-w-2xl mx-auto">
                    Menampilkan data dosen beserta fakultas, program studi dan jabatan fungsional
                </p>

            </div>

        </section>


        {{-- STATISTIK --}}
        <section class="max-w-7xl mx-auto px-6 -mt-10 mb-10">

            <div class="grid md:grid-cols-3 gap-6">

                <div class="stat-card">
                    <div class="stat-title">Total Dosen</div>
                    <div class="stat-value">{{ $totalDosen }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Fakultas</div>
                    <div class="stat-value">{{ $fakultas->count() }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Prodi</div>
                    <div class="stat-value">{{ $prodi->count() }}</div>
                </div>

            </div>

        </section>


        {{-- FILTER --}}
        <section class="max-w-7xl mx-auto px-6 mb-10">

            <div class="filter-box">

                <form method="GET" action="{{ url()->current() }}" class="grid md:grid-cols-4 gap-4">

                    <div>
                        <label class="filter-label">Fakultas</label>
                        <select name="fakultas" class="filter-input">

                            <option value="">Semua Fakultas</option>

                            @foreach ($fakultas as $f)
                                <option value="{{ $f }}" {{ request('fakultas') == $f ? 'selected' : '' }}>
                                    {{ $f }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="filter-label">Prodi</label>
                        <select name="prodi" class="filter-input">

                            <option value="">Semua Prodi</option>

                            @foreach ($prodi as $p)
                                <option value="{{ $p }}" {{ request('prodi') == $p ? 'selected' : '' }}>
                                    {{ $p }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="filter-label">Cari Nama</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="filter-input"
                            placeholder="Cari dosen...">
                    </div>

                    <div class="flex items-end gap-2">

                        <button class="btn-filter">
                            Filter
                        </button>

                        <a href="{{ url()->current() }}" class="btn-reset">
                            Reset
                        </a>

                    </div>

                </form>

            </div>

        </section>


        {{-- GRID DOSEN --}}
        <section class="max-w-7xl mx-auto px-6 pb-14">

            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse ($dosen as $d)
                    <div class="card-dosen">

                        <div class="card-header">

                            <div class="avatar">
                                {{ strtoupper(substr($d->nama, 0, 1)) }}
                            </div>

                            <h3 class="nama-dosen">
                                {{ $d->nama }}
                            </h3>

                            <p class="jabatan">
                                {{ $d->jabatan_fungsional }}
                            </p>

                        </div>

                        <div class="card-body">

                            <div class="info">
                                <span>NIDN</span>
                                <strong>{{ $d->nidn }}</strong>
                            </div>

                            <div class="info">
                                <span>Fakultas</span>
                                <strong>{{ $d->fakultas }}</strong>
                            </div>

                            <div class="info">
                                <span>Prodi</span>
                                <strong>{{ $d->prodi }}</strong>
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-4 text-center text-gray-500 py-16">
                        Data dosen tidak ditemukan
                    </div>
                @endforelse

            </div>


            {{-- PAGINATION --}}
            <div class="mt-10 flex justify-center">

                {{ $dosen->withQueryString()->links() }}

            </div>

        </section>

    </div>
    @include('frontend.components.footer')
@endsection
