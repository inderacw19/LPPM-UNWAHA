@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-penelitian">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h1 class="text-4xl font-bold text-white-800 mb-4">
                    Publikasi ISBN Buku
                </h1>
                <p class="text-white-600 text-lg max-w-2xl mx-auto">
                    Menampilkan daftar publikasi buku dosen
                </p>
            </div>
        </section>


        {{-- STATISTIK --}}
        <section class="max-w-7xl mx-auto px-6 -mt-10 mb-10">
            <div class="grid md:grid-cols-3 gap-6">

                <div class="stat-card">
                    <div class="stat-title">Total Buku</div>
                    <div class="stat-value">{{ $totalBuku }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Tahun</div>
                    <div class="stat-value">{{ $tahun->count() }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Penulis</div>
                    <div class="stat-value">{{ $totalPenulis }}</div>
                </div>

            </div>
        </section>

        {{-- Grafik --}}
        <section class="max-w-7xl mx-auto px-6 mb-10">
            <div class="grid md:grid-cols-3 gap-6">

                <div class="bg-white p-4 rounded-xl shadow">
                    <h3 class="font-semibold mb-3">Grafik Berdasarkan Tahun</h3>
                    <canvas id="chartTahun"></canvas>
                </div>

                <div class="bg-white p-4 rounded-xl shadow">
                    <h3 class="font-semibold mb-3">Grafik Berdasarkan Fakultas</h3>
                    <canvas id="chartFakultas"></canvas>
                </div>

                <div class="bg-white p-4 rounded-xl shadow">
                    <h3 class="font-semibold mb-3">Grafik Berdasarkan Prodi</h3>
                    <canvas id="chartProdi"></canvas>
                </div>

            </div>
        </section>

        {{-- FILTER --}}
        <section class="max-w-7xl mx-auto px-6 mb-8">
            <div class="filter-box">

                <form method="GET" action="{{ url()->current() }}" class="grid md:grid-cols-6 gap-4">

                    {{-- TAHUN --}}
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

                    {{-- FAKULTAS --}}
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

                    {{-- PRODI --}}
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

                    {{-- SEARCH --}}
                    <div>
                        <label class="filter-label">Cari</label>
                        <input type="text" name="search" class="filter-input" placeholder="Judul Buku"
                            value="{{ request('search') }}">
                    </div>

                    <div></div>

                    <div class="flex items-end gap-2">
                        <button class="btn-filter">Filter</button>
                        <a href="{{ url()->current() }}" class="btn-reset">Reset</a>
                    </div>

                </form>

            </div>
        </section>

        {{-- TABEL --}}
        <section class="max-w-7xl mx-auto px-6 pb-14">

            <div class="table-wrapper">

                <table class="table-penelitian">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Fakultas</th>
                            <th>Prodi</th>
                            <th>No ISBN</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Tahun</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $item)
                            <tr>

                                {{-- NO --}}
                                <td>
                                    {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                                </td>

                                {{-- JUDUL --}}
                                <td class="judul">
                                    {{ $item->judul }}
                                </td>

                                {{-- PENULIS --}}
                                <td>
                                    @if ($item->authors && $item->authors->count())
                                        <ul class="list-disc pl-4 text-sm">
                                            @foreach ($item->authors as $author)
                                                <li>{{ $author->nama }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- FAKULTAS --}}
                                <td>
                                    @if ($item->authors && $item->authors->count())
                                        <ul class="list-disc pl-4 text-sm">
                                            @foreach ($item->authors as $author)
                                                <li>{{ $author->fakultas ?? '-' }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- PRODI --}}
                                <td>
                                    @if ($item->authors && $item->authors->count())
                                        <ul class="list-disc pl-4 text-sm">
                                            @foreach ($item->authors as $author)
                                                <li>{{ $author->prodi ?? '-' }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- ISBN (BARU) --}}
                                <td>
                                    {{ $item->isbn ?? '-' }}
                                </td>

                                {{-- FILE --}}
                                <td>
                                    @if ($item->file_buku)
                                        <a href="{{ asset('storage/' . $item->file_buku) }}" download class="btn-outline">
                                            Download
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if ($item->status == 'Process')
                                        <span class="badge badge-warning">Process</span>
                                    @elseif ($item->status == 'Granted')
                                        <span class="badge badge-success">Granted</span>
                                    @else
                                        <span class="badge badge-secondary">-</span>
                                    @endif
                                </td>

                                {{-- TAHUN --}}
                                <td>
                                    {{ $item->tahun ?? '-' }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-gray-500 py-10">
                                    Data publikasi buku belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-8 flex justify-between items-center">
                <div class="text-gray-500 text-sm">
                    Total Data : {{ $data->total() }}
                </div>

                {{ $data->withQueryString()->links() }}
            </div>

        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const tahunLabels = @json(array_keys($chartTahun));
        const tahunData = @json(array_values($chartTahun));

        const fakultasLabels = @json(array_keys($chartFakultas));
        const fakultasData = @json(array_values($chartFakultas));

        const prodiLabels = @json(array_keys($chartProdi));
        const prodiData = @json(array_values($chartProdi));

        new Chart(document.getElementById('chartTahun'), {
            type: 'bar',
            data: {
                labels: tahunLabels,
                datasets: [{
                    label: 'Jumlah Buku',
                    data: tahunData
                }]
            }
        });

        new Chart(document.getElementById('chartFakultas'), {
            type: 'pie',
            data: {
                labels: fakultasLabels,
                datasets: [{
                    label: 'Jumlah Buku',
                    data: fakultasData
                }]
            }
        });

        new Chart(document.getElementById('chartProdi'), {
            type: 'doughnut',
            data: {
                labels: prodiLabels,
                datasets: [{
                    label: 'Jumlah Buku',
                    data: prodiData
                }]
            }
        });
    </script>
@endsection
