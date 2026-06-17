<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- @vite(['resources/css/app.css','resources/js/app.js']) --}}
</head>
<section class="py-24 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="mb-16">

            <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
                <span class="text-green-600">|</span> Layanan Online
            </h2>

            <p class="text-gray-500 mt-3 max-w-xl">
                Berbagai layanan digital LPPM untuk mempermudah pengelolaan penelitian,
                publikasi ilmiah, serta administrasi akademik dosen secara cepat dan transparan.
            </p>

        </div>

        <div class="grid md:grid-cols-2 gap-10">

            <!-- BISYAROH -->

            <div class="service-card">

                <div class="service-icon bg-green-100 text-green-600">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <h3 class="service-title">
                    Pengajuan Bisyaroh TA
                </h3>

                <p class="service-desc">
                    Pengajuan bisyaroh bagi dosen pembimbing tugas akhir sebagai bentuk
                    apresiasi atas bimbingan akademik mahasiswa.
                </p>

                <a href="/layanan/bisyaroh-ta" class="service-link">
                    Lihat Selengkapnya
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>


            <!-- INSENTIF ARTIKEL -->

            <div class="service-card">

                <div class="service-icon bg-blue-100 text-blue-600">
                    <i class="bi bi-journal-text"></i>
                </div>

                <h3 class="service-title">
                    Pengajuan Insentif Artikel Mandiri
                </h3>

                <p class="service-desc">
                    Fasilitas pengajuan insentif bagi dosen yang berhasil
                    mempublikasikan artikel ilmiah pada jurnal bereputasi.
                </p>

                <a href="/layanan/insentif-mandiri" class="service-link">
                    Lihat Selengkapnya
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>


            <!-- HKI -->

            <div class="service-card">

                <div class="service-icon bg-purple-100 text-purple-600">
                    <i class="bi bi-award"></i>
                </div>

                <h3 class="service-title">
                    Pengajuan HKI
                </h3>

                <p class="service-desc">
                    Pendaftaran Hak Kekayaan Intelektual untuk karya ilmiah,
                    inovasi teknologi, dan produk kreatif dosen.
                </p>

                <a href="input-hki" class="service-link">
                    Lihat Selengkapnya
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>


            <!-- ISBN -->

            <div class="service-card">

                <div class="service-icon bg-orange-100 text-orange-600">
                    <i class="bi bi-book"></i>
                </div>

                <h3 class="service-title">
                    Pengajuan ISBN
                </h3>

                <p class="service-desc">
                    Layanan pengajuan ISBN untuk buku karya dosen agar dapat
                    dipublikasikan secara resmi dan terindeks nasional.
                </p>

                <a href="input-isbn" class="service-link">
                    Lihat Selengkapnya
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</section>
