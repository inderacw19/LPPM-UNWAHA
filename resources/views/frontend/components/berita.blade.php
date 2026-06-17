<section class="py-12 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="section-title">
            Berita Terbaru
        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            @foreach ($berita ?? [] as $item)
                <div class="news-card">

                    <img src="{{ asset('storage/' . $item->gambar) }}" class="news-img">

                    <div>

                        <h3 class="news-title">
                            {{ $item->judul }}
                        </h3>

                        <p class="news-desc">
                            {{ Str::limit($item->isi, 100) }}
                        </p>

                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>
