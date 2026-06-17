<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<nav class="navbar-lppm">

    <div class="container-navbar">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/logo2.png') }}" alt="LPPM Logo">
        </a>

        <!-- DESKTOP MENU -->
        <div class="desktop-menu">

            <a href="{{ route('home') }}" class="menu-item">
                <i class="bi bi-house-door menu-icon"></i>
                Beranda
            </a>

            <a href="/profil" class="menu-item">
                <i class="bi bi-building menu-icon"></i>
                Profil
            </a>

            <a href="#" class="menu-item">
                <i class="bi bi-search menu-icon"></i>
                Penelitian
            </a>

            <a href="#" class="menu-item">
                <i class="bi bi-people menu-icon"></i>
                Pengabdian
            </a>

            <!-- PUBLIKASI -->
            <div class="dropdown">

                <button class="menu-item dropdown-btn">
                    <i class="bi bi-journal-richtext menu-icon"></i>
                    Publikasi
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                </button>

                <div class="dropdown-menu">

                    <a href="#" class="dropdown-item">
                        <i class="bi bi-book"></i>
                        Buku
                    </a>

                    <a href="#" class="dropdown-item">
                        <i class="bi bi-file-earmark-text"></i>
                        Jurnal
                    </a>

                    <a href="#" class="dropdown-item">
                        <i class="bi bi-award"></i>
                        HKI
                    </a>

                </div>
            </div>

            <!-- LAYANAN -->
            <div class="dropdown">

                <button class="menu-item dropdown-btn">
                    <i class="bi bi-gear menu-icon"></i>
                    Layanan
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                </button>

                <div class="dropdown-menu">
                    {{-- Hibah Internal --}}
                    <a href="/pengajuan/hibah-internal" class="dropdown-item">
                        <i class="bi bi-mortarboard"></i>
                        Hibah Internal 2026
                    </a>

                    {{-- Jurnal TA (MAHASISWA) --}}
                    <a href="#" class="dropdown-item">
                        <i class="bi bi-mortarboard"></i>
                        Publikasi Jurnal TA
                    </a>

                    {{-- Jurnal DOSEN MANDIRI (INSENTIF) --}}
                    <a href="#" class="dropdown-item">
                        <i class="bi bi-journal-text"></i>
                        Publikasi Artikel Dosen
                    </a>

                    {{-- HKI --}}
                    <a href="{{ url('/hki') }}" class="dropdown-item">
                        <i class="bi bi-patch-check"></i>
                        Pengajuan HKI
                    </a>

                    {{-- ISBN / Buku --}}
                    <a href="#" class="dropdown-item">
                        <i class="bi bi-bookmark-check"></i>
                        Pengajuan ISBN
                    </a>

                </div>

            </div>

            <a href="{{ route('login') }}" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Login
            </a>

        </div>

        <!-- MOBILE BUTTON -->
        <button id="menu-btn" class="mobile-btn">
            <i class="bi bi-list"></i>
        </button>

    </div>

</nav>

<!-- MOBILE MENU -->
<div id="mobile-menu" class="mobile-menu">

    <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Beranda</a>
    <a href="/profil"><i class="bi bi-building"></i> Profil</a>
    <a href="#"><i class="bi bi-search"></i> Penelitian</a>
    <a href="#"><i class="bi bi-people"></i> Pengabdian</a>

    {{-- PUBLIKASI --}}
    <a href="#">
        <i class="bi bi-book"></i> Publikasi Buku
    </a>

    <a href="#">
        <i class="bi bi-file-earmark-text"></i> Publikasi Jurnal
    </a>

    <a href="#">
        <i class="bi bi-award"></i> HKI
    </a>

    <a href="#">
        <i class="bi bi-mortarboard"></i> Jurnal TA
    </a>

    <a href="#">
        <i class="bi bi-journal-text"></i> Artikel Dosen
    </a>

    <a href="#>
        <i class="bi bi-patch-check"></i> Pengajuan HKI
    </a>

    <a href="#">
        <i class="bi bi-bookmark-check"></i> Pengajuan ISBN
    </a>

    <a href="{{ route('login') }}">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </a>

</div>

<script>
    const btn = document.getElementById("menu-btn")
    const menu = document.getElementById("mobile-menu")

    btn.addEventListener("click", () => {
        menu.classList.toggle("show-mobile")
    })
</script>
