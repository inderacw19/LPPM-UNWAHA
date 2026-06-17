<section class="news-wrapper py-24">

    <div class="max-w-7xl mx-auto px-6">


        <!-- CONTENT GRID -->

        <div class="grid md:grid-cols-3 gap-10">

            <!-- BERITA -->

            <div class="md:col-span-2 news-container">

                @include('frontend.components.berita-section')

            </div>


            <!-- PENGUMUMAN -->

            <div class="announcement-container">

                @include('frontend.components.pengumuman-section')

            </div>

        </div>

    </div>

</section>