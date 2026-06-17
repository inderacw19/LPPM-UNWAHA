<section class="py-16">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="section-title">
            Statistik Penelitian
        </h2>

        <div class="bg-white p-6 rounded-xl shadow">

            <canvas id="researchChart"></canvas>

        </div>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('researchChart');

    new Chart(ctx, {

        type: 'line',

        data: {

            labels: {!! json_encode($years) !!},

            datasets: [

                {
                    label: 'Penelitian',
                    data: {!! json_encode($researchChart) !!}
                },

                {
                    label: 'Pengabdian',
                    data: {!! json_encode($pengabdianChart) !!}
                },

                {
                    label: 'Publikasi',
                    data: {!! json_encode($publikasiChart) !!}
                }

            ]

        }

    });
</script>
