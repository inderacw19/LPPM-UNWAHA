@php

    $pengumuman = [
        [
            'judul' => 'Pembukaan Hibah Penelitian Internal Tahun 2025',
            'kategori' => 'Penelitian',
            'tanggal' => '12',
            'bulan' => 'Mar',
            'tahun' => '2025',
        ],

        [
            'judul' => 'Workshop Penulisan Artikel Jurnal Internasional',
            'kategori' => 'Workshop',
            'tanggal' => '10',
            'bulan' => 'Mar',
            'tahun' => '2025',
        ],

        [
            'judul' => 'Pengajuan HKI Dibuka Hingga Akhir Bulan Ini',
            'kategori' => 'HKI',
            'tanggal' => '7',
            'bulan' => 'Mar',
            'tahun' => '2025',
        ],

        [
            'judul' => 'Pelaporan Kemajuan Penelitian Tahap 1',
            'kategori' => 'Penelitian',
            'tanggal' => '3',
            'bulan' => 'Mar',
            'tahun' => '2025',
        ],

        [
            'judul' => 'Pendaftaran Seminar Nasional Inovasi Riset',
            'kategori' => 'Seminar',
            'tanggal' => '1',
            'bulan' => 'Mar',
            'tahun' => '2025',
        ],
    ];

@endphp


<div class="flex items-center justify-between mb-10">

    <h2 class="text-3xl font-bold text-gray-800">
        <span class="text-green-600">|</span> Pengumuman
    </h2>

    <a href="/pengumuman" class="text-yellow-500 font-semibold hover:underline">
        Lihat Semua >
    </a>

</div>


<div class="space-y-5">

    @foreach ($pengumuman as $item)
        <div class="announcement-modern">

            <div class="announcement-datebox">

                <span class="day">{{ $item['tanggal'] }}</span>
                <span class="month">{{ $item['bulan'] }}</span>

            </div>


            <div class="announcement-content">

                <span class="announcement-category">
                    {{ $item['kategori'] }}
                </span>

                <h4 class="announcement-title">
                    {{ $item['judul'] }}
                </h4>

            </div>


            <div class="announcement-arrow">

                <i class="bi bi-arrow-right"></i>

            </div>

        </div>
    @endforeach

</div>


<!-- PAGINATION -->

<div class="flex justify-center mt-10">

    <div class="pagination">

        <a href="#" class="page active">1</a>
        <a href="#" class="page">2</a>
        <a href="#" class="page">3</a>

    </div>

</div>
