@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-penelitian">

            <div class="max-w-7xl mx-auto px-6 py-16 text-center">

                <h1 class="text-4xl font-bold text-white-800 mb-4">
                    Publikasi Ilmiah
                </h1>

                <p class="text-white-600 text-lg max-w-2xl mx-auto">
                    Menampilkan berbagai hasil publikasi ilmiah dosen berupa jurnal dan Hak Kekayaan Intelektual (HKI)
                </p>

            </div>

        </section>



        {{-- MENU CARD --}}
        <section class="max-w-7xl mx-auto px-6 pb-16 -mt-8">

            <div class="grid md:grid-cols-2 gap-8">

                {{-- PUBLIKASI JURNAL --}}
                <a href="{{ route('publikasi.jurnal') }}" class="menu-card">

                    <div class="menu-icon">
                        📚
                    </div>

                    <h3 class="menu-title">
                        Publikasi Jurnal
                    </h3>

                    <p class="menu-desc">
                        Daftar publikasi jurnal ilmiah yang dihasilkan oleh dosen pada berbagai jurnal nasional dan
                        internasional.
                    </p>

                </a>



                {{-- PUBLIKASI HKI --}}
                <a href="{{ route('publikasi.hki') }}" class="menu-card">

                    <div class="menu-icon">
                        🧠
                    </div>

                    <h3 class="menu-title">
                        Publikasi HKI
                    </h3>

                    <p class="menu-desc">
                        Daftar Hak Kekayaan Intelektual yang dihasilkan oleh dosen seperti paten, hak cipta, dan karya
                        inovatif lainnya.
                    </p>

                </a>

            </div>

        </section>

    </div>
@endsection
