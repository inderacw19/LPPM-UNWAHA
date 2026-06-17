@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <h3 class="mb-4">Dashboard LPPM</h3>

        <div class="row">

            {{-- TOTAL PENELITIAN --}}
            <div class="col-md-3">
                <div class="card shadow border-0 bg-primary text-white">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Total Penelitian</h6>
                                <h2>{{ $totalPenelitian }}</h2>
                            </div>

                            <div style="font-size:35px">
                                📚
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            {{-- TOTAL PROPOSAL --}}
            <div class="col-md-3">
                <div class="card shadow border-0 bg-success text-white">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Total Proposal</h6>
                                <h2>{{ $totalProposal }}</h2>
                            </div>

                            <div style="font-size:35px">
                                📄
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            {{-- TOTAL DOSEN --}}
            <div class="col-md-3">
                <div class="card shadow border-0 bg-warning text-white">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Total Peneliti</h6>
                                <h2>{{ $totalPenelitian }}</h2>
                            </div>

                            <div style="font-size:35px">
                                👨‍🔬
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            {{-- TOTAL PUBLIKASI --}}
            <div class="col-md-3">
                <div class="card shadow border-0 bg-danger text-white">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Total Publikasi</h6>
                                <h2>0</h2>
                            </div>

                            <div style="font-size:35px">
                                📑
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>


        {{-- CHART --}}
        <div class="card shadow mt-4">

            <div class="card-header">
                Statistik Penelitian per Tahun
            </div>

            <div class="card-body">

                <canvas id="chartPenelitian"></canvas>

            </div>

        </div>


    </div>
@endsection



@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('chartPenelitian');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Jumlah Penelitian',
                    data: {!! json_encode($data) !!},
                    borderWidth: 3,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>
@endsection
