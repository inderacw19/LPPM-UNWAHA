@extends('frontend.layout.app')


@section('content')

    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-penelitian">

            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white-800 mb-4">
                    Data Penelitian
                </h1>

                <p class="text-white-600 text-lg max-w-2xl mx-auto">
                    Menampilkan daftar penelitian yang dilakukan oleh dosen
                </p>

            </div>

        </section>


        {{-- STATISTIK --}}
        <section class="max-w-7xl mx-auto px-6 -mt-10 mb-10">

            <div class="grid md:grid-cols-3 gap-6">

                <div class="stat-card">
                    <div class="stat-title">Total Penelitian</div>
                    <div class="stat-value">{{ $totalPenelitian }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Skema</div>
                    <div class="stat-value">{{ $skema->count() }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Tahun</div>
                    <div class="stat-value">{{ $tahun->count() }}</div>
                </div>

            </div>

        </section>


        {{-- FILTER --}}
        <section class="max-w-7xl mx-auto px-6 mb-8">

            <div class="filter-box">

                <form method="GET" action="{{ url()->current() }}" class="grid md:grid-cols-4 gap-4">

                    <div>
                        <label class="filter-label">Tahun</label>

                        <select name="tahun" class="filter-input">

                            <option value="">Semua Tahun</option>

                            @foreach ($tahun as $t)
                                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>
                                    {{ $t }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div>
                        <label class="filter-label">Skema</label>

                        <select name="skema" class="filter-input">

                            <option value="">Semua Skema</option>

                            @foreach ($skema as $s)
                                <option value="{{ $s }}" {{ request('skema') == $s ? 'selected' : '' }}>
                                    {{ $s }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div>
                        <label class="filter-label">Sumber Dana</label>

                        <select name="sumber_dana" class="filter-input">

                            <option value="">Semua Dana</option>

                            @foreach ($dana as $d)
                                <option value="{{ $d }}" {{ request('sumber_dana') == $d ? 'selected' : '' }}>
                                    {{ $d }}
                                </option>
                            @endforeach

                        </select>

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



        {{-- TABEL PENELITIAN --}}
        <section class="max-w-7xl mx-auto px-6 pb-14">

            <div class="table-wrapper">

                <table class="table-penelitian">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Judul Penelitian</th>
                            <th>Tim Peneliti</th>
                            <th>Tahun</th>
                            <th>Skema</th>
                            <th>Sumber Dana</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($researches as $r)
                            <tr>

                                <td>
                                    {{ ($researches->currentPage() - 1) * $researches->perPage() + $loop->iteration }}
                                </td>

                                <td class="judul">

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
                                            <div class="anggota">
                                                + {{ count($tim) - 1 }} anggota
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif

                                </td>

                                <td>

                                    <span class="badge badge-tahun">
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

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-gray-500 py-10">
                                    Data penelitian belum tersedia
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="mt-8 flex justify-between items-center">

                <div class="text-gray-500 text-sm">

                    Total Data : {{ $researches->total() }}

                </div>

                {{ $researches->withQueryString()->links() }}

            </div>

        </section>

    </div>
    @include('frontend.components.footer')

@endsection
