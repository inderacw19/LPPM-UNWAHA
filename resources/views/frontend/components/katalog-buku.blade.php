<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADER -->

        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-14">

            <h2 class="text-3xl font-bold text-gray-800">
                <span class="text-green-600">|</span> Katalog Buku
            </h2>

            <a href="/katalog-buku" class="text-yellow-500 font-semibold hover:underline">
                Lihat Semua >
            </a>

        </div>


        <!-- FILTER -->

        <div class="flex gap-3 mb-10">

            <button class="book-filter active" data-filter="all">Semua</button>
            <button class="book-filter" data-filter="referensi">Referensi</button>
            <button class="book-filter" data-filter="ajar">Buku Ajar</button>
            <button class="book-filter" data-filter="riset">Riset</button>

        </div>


        <!-- GRID BUKU -->

        <div class="grid md:grid-cols-3 gap-10" id="bookGrid">

            <!-- CARD BUKU 1 -->

            <div class="book-card" data-category="referensi">

                <div class="book-image">

                    <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c">

                    <span class="isbn-badge">ISBN 978-602-1234</span>

                </div>

                <div class="book-content">

                    <span class="book-badge">
                        Buku Referensi
                    </span>

                    <h3 class="book-title">
                        Metodologi Penelitian Pendidikan
                    </h3>

                    <!-- RATING -->

                    <div class="book-rating">

                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>

                        <span>4.5</span>

                    </div>

                    <div class="book-meta">

                        <span>
                            <i class="bi bi-person"></i>
                            Dr. Ahmad Fauzi
                        </span>

                        <span>
                            <i class="bi bi-calendar"></i>
                            2024
                        </span>

                    </div>

                    <p class="book-desc">
                        Buku ini membahas berbagai pendekatan penelitian
                        pendidikan mulai dari metode kuantitatif hingga kualitatif.
                    </p>

                    <button onclick="openBookModal()" class="preview-btn">
                        Preview Buku
                    </button>

                </div>

            </div>


            <!-- CARD BUKU 2 -->

            <div class="book-card" data-category="ajar">

                <div class="book-image">

                    <img src="https://images.unsplash.com/photo-1524578271613-d550eacf6090">

                    <span class="isbn-badge">ISBN 978-602-7788</span>

                </div>

                <div class="book-content">

                    <span class="book-badge">
                        Buku Ajar
                    </span>

                    <h3 class="book-title">
                        Manajemen Pendidikan Modern
                    </h3>

                    <div class="book-rating">

                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star"></i>

                        <span>4.0</span>

                    </div>

                    <div class="book-meta">

                        <span>
                            <i class="bi bi-person"></i>
                            Dr. Siti Rahma
                        </span>

                        <span>
                            <i class="bi bi-calendar"></i>
                            2023
                        </span>

                    </div>

                    <p class="book-desc">
                        Pembahasan tentang manajemen pendidikan berbasis
                        transformasi digital dan kepemimpinan modern.
                    </p>

                    <button onclick="openBookModal()" class="preview-btn">
                        Preview Buku
                    </button>

                </div>

            </div>


            <!-- CARD BUKU 3 -->

            <div class="book-card" data-category="riset">

                <div class="book-image">

                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794">

                    <span class="isbn-badge">ISBN 978-602-8899</span>

                </div>

                <div class="book-content">

                    <span class="book-badge">
                        Buku Riset
                    </span>

                    <h3 class="book-title">
                        Analisis Data Penelitian dengan Python
                    </h3>

                    <div class="book-rating">

                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>

                        <span>5.0</span>

                    </div>

                    <div class="book-meta">

                        <span>
                            <i class="bi bi-person"></i>
                            Dr. Budi Santoso
                        </span>

                        <span>
                            <i class="bi bi-calendar"></i>
                            2025
                        </span>

                    </div>

                    <p class="book-desc">
                        Panduan praktis analisis data penelitian menggunakan
                        Python dan machine learning untuk akademisi.
                    </p>

                    <button onclick="openBookModal()" class="preview-btn">
                        Preview Buku
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- MODAL PREVIEW BUKU -->

<div id="bookModal" class="book-modal">

    <div class="modal-content">

        <span class="close-modal" onclick="closeBookModal()">×</span>

        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794">

        <h3 class="text-xl font-semibold mb-3">
            Metodologi Penelitian Pendidikan
        </h3>

        <p class="text-gray-600">
            Buku ini memberikan panduan lengkap tentang metodologi penelitian
            pendidikan modern yang digunakan dalam penelitian akademik.
        </p>

    </div>

</div>

<script>
    // FILTER

    const filters = document.querySelectorAll(".book-filter");
    const books = document.querySelectorAll(".book-card");

    filters.forEach(btn => {

        btn.addEventListener("click", () => {

            filters.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            let filter = btn.dataset.filter;

            books.forEach(book => {

                if (filter === "all") {
                    book.style.display = "block";
                } else {
                    book.style.display =
                        book.dataset.category === filter ? "block" : "none";
                }

            });

        });

    });


    // MODAL

    function openBookModal() {
        document.getElementById("bookModal").style.display = "flex";
    }

    function closeBookModal() {
        document.getElementById("bookModal").style.display = "none";
    }
</script>
