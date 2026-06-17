@extends('frontend.layout.app')

@section('content')

    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="bg-gradient-to-r from-green-600 to-emerald-500">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Dashboard Publikasi Jurnal
                </h1>

                <p class="text-white/90 text-lg max-w-2xl mx-auto">
                    Integrasi publikasi dosen (Luaran TA & Artikel Mandiri) dalam satu sistem terpusat.
                </p>
            </div>
        </section>

        {{-- STATISTIK --}}
        <section class="max-w-7xl mx-auto px-6 -mt-10 mb-10">
            <div class="grid md:grid-cols-4 gap-6">

                <div class="bg-white rounded-2xl shadow border p-6">
                    <div class="text-sm text-gray-500">Total Publikasi</div>
                    <div class="text-3xl font-bold mt-2">
                        {{ $jurnals->total() }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow border p-6">
                    <div class="text-sm text-gray-500">Luaran TA</div>
                    <div class="text-3xl font-bold mt-2">
                        {{ $jurnals->where('jenis_luaran', 'TA')->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow border p-6">
                    <div class="text-sm text-gray-500">Artikel Pribadi</div>
                    <div class="text-3xl font-bold mt-2">
                        {{ $jurnals->where('jenis_luaran', 'PRIBADI')->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow border p-6">
                    <div class="text-sm text-gray-500">Sudah Terbit</div>
                    <div class="text-3xl font-bold mt-2 text-green-600">
                        {{ $jurnals->whereNotNull('link_jurnal')->count() }}
                    </div>
                </div>

            </div>
        </section>

        {{-- FILTER --}}
        <section class="max-w-7xl mx-auto px-6 mb-8">
            <div class="bg-white rounded-2xl shadow border p-6">

                <form method="GET" class="grid md:grid-cols-5 gap-4">

                    <input type="hidden" name="page" value="1">

                    <select name="jenis_luaran" class="rounded-lg border-gray-300">
                        <option value="">Semua</option>
                        <option value="TA" {{ request('jenis_luaran') == 'TA' ? 'selected' : '' }}>TA</option>
                        <option value="PRIBADI" {{ request('jenis_luaran') == 'PRIBADI' ? 'selected' : '' }}>Pribadi
                        </option>
                    </select>

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis"
                        class="rounded-lg border-gray-300">

                    <button class="bg-green-600 text-white rounded-lg py-2">
                        Filter
                    </button>

                    <a href="{{ url()->current() }}" class="bg-gray-200 text-center py-2 rounded-lg">
                        Reset
                    </a>

                </form>

            </div>
        </section>

        {{-- TABLE --}}
        <section class="max-w-7xl mx-auto px-6 pb-16">

            <div class="bg-white rounded-2xl shadow border overflow-hidden">

                <table class="min-w-full text-sm">

                    <thead class="bg-gray-100 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Penulis</th>
                            <th class="px-4 py-3">Luaran</th>
                            <th class="px-4 py-3">Link</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jurnals as $item)
                            @php
                                $authors = $item->authors->sortBy('urutan_penulis');
                                $firstAuthor = $authors->first();
                            @endphp

                            <tr class="border-b hover:bg-gray-50">

                                {{-- NO --}}
                                <td class="px-4 py-3">
                                    {{ ($jurnals->currentPage() - 1) * $jurnals->perPage() + $loop->iteration }}
                                </td>

                                {{-- JUDUL --}}
                                <td class="px-4 py-3 font-semibold">
                                    {{ $item->module->judul_artikel ?? '-' }}

                                    <div class="text-xs text-gray-500">
                                        {{ $item->module->nama_jurnal ?? '-' }}
                                    </div>
                                </td>

                                {{-- AUTHORS --}}
                                <td class="px-4 py-3">
                                    @foreach ($item->authors->sortBy('urutan_penulis') as $i => $a)
                                        @php
                                            $nama =
                                                $a->author_type === 'dosen'
                                                    ? optional($a->dosen)->nama
                                                    : $a->nama_manual;

                                            $prodi = $a->prodi ?? '-';
                                        @endphp

                                        <div class="{{ $i === 0 ? 'font-bold text-blue-600' : '' }}">
                                            {{ $i + 1 }}. {{ $nama }} ({{ $a->fakultas }} -
                                            {{ $prodi }})
                                        </div>
                                    @endforeach
                                </td>

                                {{-- LUARAN --}}
                                <td class="px-4 py-3">

                                    @php
                                        $luaran = $item->jenis_luaran ?? 'PRIBADI';
                                    @endphp

                                    @if ($item->jenis_luaran === 'TA')
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">
                                            Luaran TA
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">
                                            Artikel Mandiri
                                        </span>
                                    @endif

                                </td>

                                {{-- LINK --}}
                                <td class="px-4 py-3">
                                    @if ($item->link_jurnal)
                                        <a href="{{ $item->link_jurnal }}" target="_blank"
                                            class="text-green-600 underline">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td class="px-4 py-3">
                                    @if ($item->link_jurnal)
                                        <span class="text-green-600 text-xs font-semibold">Terbit</span>
                                    @else
                                        <span class="text-yellow-600 text-xs font-semibold">Draft</span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-500">
                                    Tidak ada data
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">
                {{ $jurnals->withQueryString()->links() }}
            </div>

        </section>

    </div>

@endsection
