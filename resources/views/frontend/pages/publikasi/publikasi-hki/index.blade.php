@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-penelitian">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Publikasi HKI
                </h1>
                <p class="text-white text-lg max-w-2xl mx-auto">
                    Menampilkan daftar Hak Kekayaan Intelektual dosen
                </p>
            </div>
        </section>

        {{-- STATISTIK --}}
        <section class="max-w-7xl mx-auto px-6 -mt-10 mb-10">
            <div class="grid md:grid-cols-3 gap-6">

                <div class="stat-card">
                    <div class="stat-title">Total HKI</div>
                    <div class="stat-value">{{ $totalHKI }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Tahun</div>
                    <div class="stat-value">{{ $tahun->count() }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Pencipta</div>
                    <div class="stat-value">{{ $totalPencipta }}</div>
                </div>

            </div>
        </section>
        <section class="max-w-7xl mx-auto px-6 mb-10">
            <div class="grid md:grid-cols-2 gap-6">

                <div class="bg-white p-4 rounded-xl shadow">
                    <h3 class="font-semibold mb-3">HKI per Tahun</h3>
                    <canvas id="chartTahun"></canvas>
                </div>

                <div class="bg-white p-4 rounded-xl shadow">
                    <h3 class="font-semibold mb-3">HKI per Fakultas</h3>
                    <canvas id="chartFakultas"></canvas>
                </div>

            </div>
        </section>

        {{-- FILTER --}}
        <section class="max-w-7xl mx-auto px-6 mb-8">
            <div class="filter-box">

                <form method="GET" action="{{ url()->current() }}" class="grid md:grid-cols-6 gap-4">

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
                        <label class="filter-label">Cari</label>
                        <input type="text" name="search" class="filter-input" placeholder="Judul HKI"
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

        <section class="max-w-7xl mx-auto px-6 pb-14">

            <div class="bg-white rounded-xl shadow p-4 overflow-x-auto">

                <table class="table-penelitian w-full">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No HKI</th>
                            <th>Judul</th>
                            <th>Pencipta</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $item)
                            @php
                                $module = $item->module;

                                $mapFakultas = [
                                    'FAI' => 'Fakultas Agama Islam',
                                    'FTI' => 'Fakultas Teknologi dan Informasi',
                                    'FP' => 'Fakultas Pertanian',
                                    'FIP' => 'Fakultas Ilmu Pendidikan',
                                    'FE' => 'Fakultas Ekonomi',
                                ];
                            @endphp

                            <tr>

                                {{-- NO --}}
                                <td>
                                    {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                                </td>

                                {{-- NO HKI --}}
                                <td>{{ $module->nomor ?? '-' }}</td>

                                {{-- JUDUL --}}
                                <td class="font-semibold">
                                    {{ $module->judul ?? '-' }}
                                </td>

                                {{-- PENCIPTA + FAKULTAS + PRODI --}}
                                <td>
                                    @if ($item->submissionAuthors && $item->submissionAuthors->count())
                                        @foreach ($item->submissionAuthors->sortBy('urutan') as $a)
                                            @php
                                                $nama =
                                                    $a->author_type === 'dosen' && $a->dosen
                                                        ? $a->dosen->nama
                                                        : $a->nama_manual ?? '-';

                                                $fakultas =
                                                    $a->author_type === 'dosen' && $a->dosen
                                                        ? $a->dosen->fakultas
                                                        : $mapFakultas[$a->fakultas] ?? ($a->fakultas ?? '-');

                                                $prodi =
                                                    $a->author_type === 'dosen' && $a->dosen
                                                        ? $a->dosen->prodi
                                                        : $a->prodi ?? '-';
                                            @endphp

                                            <div class="mb-2">
                                                <div class="{{ $a->role == 'ketua' ? 'font-bold text-blue-600' : '' }}">
                                                    {{ $nama }}

                                                    @if ($a->role == 'ketua')
                                                        <span
                                                            class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded ml-1">
                                                            Ketua
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="text-xs text-gray-600">
                                                    {{ $fakultas }} - {{ $prodi }}
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- JENIS --}}
                                <td>{{ $module->jenis ?? '-' }}</td>

                                {{-- TANGGAL --}}
                                <td>
                                    {{ $module->tanggal_pengumuman ? \Carbon\Carbon::parse($module->tanggal_pengumuman)->format('d M Y') : '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if ($item->status == 'diajukan')
                                        <span class="badge badge-warning">Diajukan</span>
                                    @elseif ($item->status == 'disetujui')
                                        <span class="badge badge-success">Disetujui</span>
                                    @elseif ($item->status == 'ditolak')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $item->status }}</span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-gray-500 py-10">
                                    Data HKI belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-6">
                {{ $data->withQueryString()->links() }}
            </div>

        </section>

    </div>
    @include('frontend.components.footer')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const tahunLabels = @json(array_keys($chartTahun));
        const tahunData = @json(array_values($chartTahun));

        const fakultasLabels = @json(array_keys($chartFakultas));
        const fakultasData = @json(array_values($chartFakultas));

        new Chart(document.getElementById('chartTahun'), {
            type: 'bar',
            data: {
                labels: tahunLabels,
                datasets: [{
                    label: 'Jumlah HKI',
                    data: tahunData
                }]
            }
        });

        new Chart(document.getElementById('chartFakultas'), {
            type: 'bar',
            data: {
                labels: fakultasLabels,
                datasets: [{
                    label: 'Jumlah HKI',
                    data: fakultasData
                }]
            }
        });
    </script>
@endsection
