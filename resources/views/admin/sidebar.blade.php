<div class="sidebar d-flex flex-column">

    <!-- HEADER -->
    <div class="sidebar-header d-flex align-items-center p-3">
        <img src="{{ asset('images/logo2.png') }}" width="42" class="me-2">

        <div>
            <h6 class="mb-0 fw-bold text-white">LPPM Admin</h6>
            <small class="text-light opacity-75">Research System</small>
        </div>
    </div>

    <hr class="sidebar-divider">

    <!-- MENU -->
    <ul class="nav flex-column px-2 flex-grow-1 sidebar-menu">

        <li class="nav-item">
            <a href="/admin/dashboard" class="nav-link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="/admin/research" class="nav-link">
                <i class="bi bi-journal-text"></i>
                <span>Data Penelitian</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="/admin/pengabdian" class="nav-link">
                <i class="bi bi-heart"></i>
                <span>Data Pengabdian</span>
            </a>
        </li>


        <!-- PUBLIKASI -->
        <li class="nav-item">

            <div class="nav-link dropdown-toggle-menu" onclick="toggleMenu('menuPublikasi')">
                <i class="bi bi-book"></i>
                <span>Data Publikasi</span>
                <i class="bi bi-chevron-down arrow"></i>
            </div>

            <ul class="nav flex-column submenu" id="menuPublikasi">

                <li class="nav-item">
                    <a href="/admin/publikasi-buku" class="nav-link">
                        <i class="bi bi-bookmark"></i>
                        Publikasi Buku
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/admin/publikasi-jurnal" class="nav-link">
                        <i class="bi bi-journal"></i>
                        Publikasi Jurnal
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/admin/publikasi-hki" class="nav-link">
                        <i class="bi bi-award"></i>
                        Publikasi HKI
                    </a>
                </li>

            </ul>

        </li>


        <li class="nav-item">
            <a href="/admin/dosen" class="nav-link">
                <i class="bi bi-people"></i>
                <span>Data Dosen</span>
            </a>
        </li>


        <!-- BERITA -->
        <li class="nav-item">
            <a href="/admin/berita" class="nav-link">
                <i class="bi bi-newspaper"></i>
                <span>Berita</span>
            </a>
        </li>

        <!-- PENGUMUMAN -->
        <li class="nav-item">
            <a href="/admin/pengumuman" class="nav-link">
                <i class="bi bi-megaphone"></i>
                <span>Pengumuman</span>
            </a>
        </li>

        <!-- KATALOG BUKU -->
        <li class="nav-item">
            <a href="{{ route('admin.buku.index') }}" class="nav-link">
                <i class="bi bi-book-half"></i>
                <span>Katalog Buku</span>
            </a>
        </li>


        <li class="nav-item">
            <a href="/admin/proposal" class="nav-link">
                <i class="bi bi-file-earmark-text"></i>
                <span>Proposal</span>
            </a>
        </li>

    </ul>
    <!-- LOGOUT -->
    <div class="px-3 pb-3 mt-auto">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </button>
        </form>

    </div>
</div>
<script>
    function toggleMenu(id) {

        let menu = document.getElementById(id);

        if (menu.style.display === "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }

    }
</script>
