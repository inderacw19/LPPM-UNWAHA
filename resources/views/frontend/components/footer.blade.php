<footer class="footer-wrapper">

    <!-- WAVE ANIMATION -->

    <div class="footer-waves">

        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path
                d="M0,64L60,74.7C120,85,240,107,360,106.7C480,107,600,85,720,69.3C840,53,960,43,1080,53.3C1200,64,1320,96,1380,112L1440,128V0H0Z">
            </path>
        </svg>

    </div>



    <div class="max-w-7xl mx-auto px-6 py-20">

        <div class="grid md:grid-cols-4 gap-12">


            <!-- ARSIP BERITA -->

            <div>

                <h3 class="footer-title">Arsip Berita</h3>

                <ul class="footer-list">

                    <li><a href="#"><i class="bi bi-calendar"></i> Berita 2025</a></li>
                    <li><a href="#"><i class="bi bi-calendar"></i> Berita 2024</a></li>
                    <li><a href="#"><i class="bi bi-calendar"></i> Berita 2023</a></li>
                    <li><a href="#"><i class="bi bi-calendar"></i> Berita 2022</a></li>
                    <li><a href="#"><i class="bi bi-calendar"></i> Berita 2021</a></li>

                </ul>

            </div>


            <!-- ARSIP PENGUMUMAN -->

            <div>

                <h3 class="footer-title">Arsip Pengumuman</h3>

                <ul class="footer-list">

                    <li><a href="#"><i class="bi bi-megaphone"></i> Pengumuman 2025</a></li>
                    <li><a href="#"><i class="bi bi-megaphone"></i> Pengumuman 2024</a></li>
                    <li><a href="#"><i class="bi bi-megaphone"></i> Pengumuman 2023</a></li>
                    <li><a href="#"><i class="bi bi-megaphone"></i> Pengumuman 2022</a></li>
                    <li><a href="#"><i class="bi bi-megaphone"></i> Pengumuman 2021</a></li>

                </ul>

            </div>


            <!-- LINK TERKAIT -->

            <div>

                <h3 class="footer-title">Link Terkait</h3>

                <ul class="footer-list">

                    <li>
                        <a href="https://unwaha.ac.id" target="_blank">
                            <i class="bi bi-globe"></i> Universitas Wahab Hasbullah
                        </a>
                    </li>

                    <li>
                        <a href="https://ojs.unwaha.ac.id/" target="_blank">
                            <i class="bi bi-journal-text"></i> OJS Unwaha
                        </a>
                    </li>

                    <li>
                        <a href="https://ejournal.unwaha.ac.id" target="_blank">
                            <i class="bi bi-book"></i> E-Journal Unwaha
                        </a>
                    </li>

                </ul>

            </div>


            <!-- ALAMAT + MAP -->

            <div>

                <h3 class="footer-title">Alamat Kampus</h3>

                <p class="footer-address">
                    <i class="bi bi-geo-alt"></i>
                    Jl. Garuda No.9, Tambakberas,
                    Jombang, Jawa Timur
                </p>

                <div class="footer-map">

                    <iframe
                        src="https://maps.google.com/maps?q=universitas%20wahab%20hasbullah&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        loading="lazy">
                    </iframe>

                </div>

            </div>


        </div>

    </div>



    <!-- FOOTER BOTTOM -->

    <div class="footer-bottom">

        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">

            <p>
                © {{ date('Y') }} LPPM Universitas Wahab Hasbullah
            </p>

            <div class="footer-social">

                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>

            </div>

        </div>

    </div>



    <!-- BACK TO TOP -->

    <button id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </button>

</footer>

<script>
    const backToTop = document.getElementById("backToTop");

    window.addEventListener("scroll", function() {

        if (window.scrollY > 400) {
            backToTop.style.display = "block";
        } else {
            backToTop.style.display = "none";
        }

    });

    backToTop.addEventListener("click", function() {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    });
</script>
