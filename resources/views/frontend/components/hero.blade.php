<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>e-LPPM</title>

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<section class="hero-lppm">

    {{-- animated shapes --}}
    <div class="hero-shape shape1"></div>
    <div class="hero-shape shape2"></div>
    <div class="hero-shape shape3"></div>

    {{-- floating research icons --}}
    <i class="bi bi-mortarboard floating-icon icon1"></i>
    <i class="bi bi-lightbulb floating-icon icon2"></i>
    <i class="bi bi-journal-richtext floating-icon icon3"></i>

    <div class="container mx-auto px-6 py-24">

        <div class="grid md:grid-cols-2 gap-12 items-center">

            {{-- LEFT CONTENT --}}
            <div class="hero-left">

                <h1 class="hero-title">
                    <span id="typing-text"></span>
                    <span class="hero-highlight">e-LPPM</span>
                </h1>

                <p class="hero-subtitle">
                    Sistem informasi terintegrasi untuk pengelolaan penelitian,
                    pengabdian masyarakat, dan publikasi dosen secara modern,
                    transparan, dan profesional.
                </p>

                <div class="hero-buttons">

                    <a href="/pengajuan/hibah-internal" class="btn-hero-secondary">
                        <i class="bi bi-cloud-upload"></i>
                        Submit Proposal Hibah Internal
                    </a>
                    <a href="/pengajuan/hibah-internal/tracking" class="btn-hero-secondary">
                        <i class="bi bi-cloud-upload"></i>
                        Tracking Pengajuan Hibah Internal
                    </a>

                </div>

            </div>

            {{-- RIGHT CONTENT --}}
            <div class="hero-stats">

                <a href="/penelitian" class="stat-link">
                    <div class="stat-card">
                        <div class="stat-icon research">
                            <i class="bi bi-search"></i>
                        </div>
                        {{-- <div>
                            <p class="stat-number counter" data-target="{{ $totalResearch }}">0</p>
                            <p class="stat-label">Penelitian</p>
                        </div> --}}
                    </div>
                </a>

                <a href="{{ url('/pengabdian') }}" class="stat-link">
                    <div class="stat-card">
                        <div class="stat-icon community">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            {{-- <p class="stat-number counter" data-target="{{ $totalPengabdian }}">0</p> --}}
                            <p class="stat-label">Pengabdian</p>
                        </div>
                    </div>
                </a>

                <a href="#" class="stat-link">
                    <div class="stat-card">
                        <div class="stat-icon publication">
                            <i class="bi bi-journal-richtext"></i>
                        </div>
                        <div>
                            {{-- <p class="stat-number counter" data-target="{{ $totalPublikasi }}">0</p> --}}
                            <p class="stat-label">Publikasi</p>
                        </div>
                    </div>
                </a>

                <a href="{{ url('/dosen') }}" class="stat-link">
                    <div class="stat-card">
                        <div class="stat-icon lecturer">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div>
                            <p class="stat-number counter" data-target="{{ $totalDosen }}">0</p>
                            <p class="stat-label">Dosen</p>
                        </div>
                    </div>
                </a>

            </div>

        </div>

    </div>

</section>
