@extends('frontend.layout.app')

@section('content')

    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-pengabdian">

            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white-800 mb-4">
                    Pengabdian Kepada Masyarakat
                </h1>

                <p class="text-white-600 text-lg max-w-2xl mx-auto">
                    Kegiatan pengabdian kepada masyarakat yang dilakukan oleh dosen
                </p>

            </div>

        </section>


        {{-- STATISTIK --}}
        <section class="max-w-7xl mx-auto px-6 -mt-10 mb-10">

            <div class="grid md:grid-cols-3 gap-6">

                <div class="stat-card">
                    <div class="stat-title">Total Pengabdian</div>
                    <div class="stat-value">{{ $totalPengabdian }}</div>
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
        <section class="max-w-7xl mx-auto px-6 mb-10">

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


        {{-- GRID PENGABDIAN --}}
        <section class="max-w-7xl mx-auto px-6 pb-14">

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($pengabdian as $p)
                    <div class="card-pengabdian">

                        <div class="card-body">

                            <h3 class="judul">
                                {{ $p->judul }}
                            </h3>

                            {{-- TIM --}}
                            <div class="tim">

                                @if ($p->tim_peneliti)
                                    <strong>
                                        {{ $p->tim_peneliti[0]['nama'] ?? '-' }}
                                    </strong>

                                    @if (count($p->tim_peneliti) > 1)
                                        <span class="anggota">
                                            + {{ count($p->tim_peneliti) - 1 }} anggota
                                        </span>
                                    @endif
                                @endif

                            </div>


                            {{-- BADGE --}}
                            <div class="badge-group">

                                <span class="badge badge-tahun">
                                    {{ $p->tahun }}
                                </span>

                                <span class="badge badge-skema">
                                    {{ $p->skema }}
                                </span>

                                <span class="badge badge-dana">
                                    {{ $p->sumber_dana }}
                                </span>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-3 text-center text-grey-500 py-16">
                        Data pengabdian belum tersedia
                    </div>
                @endforelse

            </div>


            {{-- PAGINATION --}}
            <div class="mt-10 flex justify-center">

                {{ $pengabdian->withQueryString()->links() }}

            </div>

        </section>

    </div>
    @include('frontend.components.footer')

@endsection
