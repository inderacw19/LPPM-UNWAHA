@php

    $berita = [
        [
            'judul' => 'Dosen Universitas Berhasil Mempublikasikan Artikel pada Jurnal Internasional Bereputasi',
            'kategori' => 'Penelitian',
            'tanggal' => '12',
            'bulan' => 'Mar',
            'tahun' => '2025',
            'gambar' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644',
            'isi' =>
                'Prestasi membanggakan kembali diraih oleh dosen universitas yang berhasil mempublikasikan artikel ilmiah pada jurnal internasional bereputasi.',
            'slug' => '#',
        ],

        [
            'judul' => 'Program Pengabdian Masyarakat Berbasis Teknologi Digital',
            'kategori' => 'Pengabdian',
            'tanggal' => '8',
            'bulan' => 'Mar',
            'tahun' => '2025',
            'gambar' => 'https://images.unsplash.com/photo-1581091012184-5c63a8f2d8f6',
            'isi' => 'Kegiatan pengabdian masyarakat melalui pelatihan teknologi digital.',
            'slug' => '#',
        ],

        [
            'judul' => 'Workshop Penulisan Artikel Ilmiah',
            'kategori' => 'Workshop',
            'tanggal' => '5',
            'bulan' => 'Mar',
            'tahun' => '2025',
            'gambar' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b',
            'isi' => 'Workshop peningkatan kemampuan menulis artikel ilmiah.',
            'slug' => '#',
        ],

        [
            'judul' => 'Seminar Nasional Inovasi Penelitian',
            'kategori' => 'Seminar',
            'tanggal' => '1',
            'bulan' => 'Mar',
            'tahun' => '2025',
            'gambar' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94',
            'isi' => 'Seminar nasional membahas perkembangan riset terbaru.',
            'slug' => '#',
        ],
    ];

@endphp



<div class="flex items-center justify-between mb-10">

    <h2 class="text-3xl font-bold text-gray-800">
        <span class="text-green-600">|</span> Berita Terbaru
    </h2>

    <a href="/berita" class="text-yellow-500 font-semibold hover:underline">
        Lihat Semua >
    </a>

</div>



<div class="grid md:grid-cols-3 gap-8">


    <!-- BERITA UTAMA -->

    <div class="md:col-span-2">

        @php $utama = $berita[0]; @endphp

        <div class="featured-news">

            <div class="featured-image">

                <img src="{{ $utama['gambar'] }}">

                <div class="date-badge">

                    <span class="date-day">{{ $utama['tanggal'] }}</span>
                    <span class="date-month">{{ $utama['bulan'] }}</span>

                </div>

                <span class="category-badge">
                    {{ $utama['kategori'] }}
                </span>

            </div>


            <div class="featured-content">

                <h3 class="featured-title">
                    {{ $utama['judul'] }}
                </h3>

                <p class="featured-desc">
                    {{ Str::limit($utama['isi'], 140) }}
                </p>

                <a href="{{ $utama['slug'] }}" class="news-link">
                    Baca Selengkapnya →
                </a>

            </div>

        </div>

    </div>



    <!-- BERITA KECIL -->

    <div class="space-y-6">

        @foreach (array_slice($berita, 1, 3) as $item)
            <div class="small-news">

                <div class="small-image">

                    <img src="{{ $item['gambar'] }}">

                    <div class="date-badge small">

                        <span>{{ $item['tanggal'] }}</span>

                    </div>

                </div>

                <div>

                    <span class="category-badge small">
                        {{ $item['kategori'] }}
                    </span>

                    <h4 class="small-title">
                        {{ $item['judul'] }}
                    </h4>

                </div>

            </div>
        @endforeach

    </div>


</div>



<!-- PAGINATION -->

<div class="flex justify-center mt-14">

    <div class="pagination">

        <a href="#" class="page active">1</a>
        <a href="#" class="page">2</a>
        <a href="#" class="page">3</a>

    </div>

</div>
