@extends('layouts.app')
@section('title', 'dashboard - Nu Mart')

@section('content')
    <!-- / Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- / statistik -->
        <div class="row g-6 mb-3">
            <h3 class="fw-bold fs-1 text-black">Akun Keuangan</h3>
            <!-- data akun -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title fw-bold">BJB <br> 12345678</h5>
                            @if (Request::is('finance*'))
                                <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalAddTransfer" type="button">
                                    Pemindahan Uang
                                </button>
                            @endif

                        </div>
                    </div>
                    <div class="card-body d-flex flex-column ">
                        <!-- Doughnut Chart -->
                        <canvas id="chart1" class=" mb-3" data-height="250"></canvas>
                        <ul class="doughnut-legend d-flex flex-column gap-2 ps-0 mb-2 pt-1">
                            <li class="ct-series-0 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pemasukan"></span>
                                    Pemasukan
                                    Lain</p>

                                <p class="">Rp 2.400.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pengeluaran"></span>
                                    Pengeluaran Lain</p>

                                <p class="">Rp 500.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between fw-bold text-black fs-5">
                                <p class="mb-0 ">Sisa Saldo</p>
                                <p class="">Rp 50.000</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- data akun -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title fw-bold">BNI Syariah <br> 12345678</h5>
                            @if (Request::is('finance*'))
                                <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalAddTransfer" type="button">
                                    Pemindahan Uang
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column ">
                        <!-- Doughnut Chart -->
                        <canvas id="chart2" class=" mb-3" data-height="250"></canvas>
                        <ul class="doughnut-legend d-flex flex-column gap-2 ps-0 mb-2 pt-1">
                            <li class="ct-series-0 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pemasukan"></span>
                                    Pemasukan
                                    Lain</p>

                                <p class="">Rp 2.400.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pengeluaran"></span>
                                    Pengeluaran Lain</p>

                                <p class="">Rp 500.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between fw-bold text-black fs-5">
                                <p class="mb-0 ">Sisa Saldo</p>
                                <p class="">Rp 50.000</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- data akun -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title fw-bold">BCA <br> 12345678</h5>
                            @if (Request::is('finance*'))
                                <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalAddTransfer" type="button">
                                    Pemindahan Uang
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column ">
                        <!-- Doughnut Chart -->
                        <canvas id="chart3" class=" mb-3" data-height="250"></canvas>
                        <ul class="doughnut-legend d-flex flex-column gap-2 ps-0 mb-2 pt-1">
                            <li class="ct-series-0 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pemasukan"></span>
                                    Pemasukan
                                    Lain</p>

                                <p class="">Rp 2.400.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pengeluaran"></span>
                                    Pengeluaran Lain</p>

                                <p class="">Rp 500.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between fw-bold text-black fs-5">
                                <p class="mb-0 ">Sisa Saldo</p>
                                <p class="">Rp 50.000</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- data akun -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title fw-bold">BNI <br> 93242832</h5>
                            @if (Request::is('finance*'))
                                <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalAddTransfer" type="button">
                                    Pemindahan Uang
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column ">
                        <!-- Doughnut Chart -->
                        <canvas id="chart4" class=" mb-3" data-height="250"></canvas>
                        <ul class="doughnut-legend d-flex flex-column gap-2 ps-0 mb-2 pt-1">
                            <li class="ct-series-0 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pemasukan"></span>
                                    Pemasukan
                                    Lain</p>

                                <p class="">Rp 2.400.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pengeluaran"></span>
                                    Pengeluaran Lain</p>

                                <p class="">Rp 500.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between fw-bold text-black fs-5">
                                <p class="mb-0 ">Sisa Saldo</p>
                                <p class="">Rp 50.000</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- data akun -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title fw-bold">BRI <br> 12933823</h5>
                            @if (Request::is('finance*'))
                                <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalAddTransfer" type="button">
                                    Pemindahan Uang
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column ">
                        <!-- Doughnut Chart -->
                        <canvas id="chart5" class=" mb-3" data-height="250"></canvas>
                        <ul class="doughnut-legend d-flex flex-column gap-2 ps-0 mb-2 pt-1">
                            <li class="ct-series-0 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pemasukan"></span>
                                    Pemasukan
                                    Lain</p>

                                <p class="">Rp 2.400.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pengeluaran"></span>
                                    Pengeluaran Lain</p>

                                <p class="">Rp 500.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between fw-bold text-black fs-5">
                                <p class="mb-0 ">Sisa Saldo</p>
                                <p class="">Rp 50.000</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- data akun -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title fw-bold">BSI <br> 24557453</h5>
                            @if (Request::is('finance*'))
                                <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalAddTransfer" type="button">
                                    Pemindahan Uang
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column ">
                        <!-- Doughnut Chart -->
                        <canvas id="chart6" class=" mb-3" data-height="250"></canvas>
                        <ul class="doughnut-legend d-flex flex-column gap-2 ps-0 mb-2 pt-1">
                            <li class="ct-series-0 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pemasukan"></span>
                                    Pemasukan
                                    Lain</p>

                                <p class="">Rp 2.400.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between">
                                <p class="mb-0"> <span
                                        class="badge badge-dot my-2 cursor-pointer rounded-pill badge-pengeluaran"></span>
                                    Pengeluaran Lain</p>

                                <p class="">Rp 500.000</p>
                            </li>
                            <li class="ct-series-1 d-flex justify-content-between fw-bold text-black fs-5">
                                <p class="mb-0 ">Sisa Saldo</p>
                                <p class="">Rp 50.000</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('keuangan.financial-account.partials.modal-add-transfer')
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">

    <style>
        canvas {
            max-width: 100%;
            max-height: 350px;
            width: 100%;
            height: 350px;
        }
    </style>
@endpush

@push('scripts')
    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/charts/chart.js"></script>

    <!-- chart produk terjual -->
    <script>
        $(document).ready(function() {
            // Daftar ID dari semua canvas chart
            var chartIds = ['chart1', 'chart2', 'chart3', 'chart4', 'chart5', 'chart6'];

            // Data untuk setiap chart (ubah sesuai kebutuhan Anda)
            var chartData = [{
                    data: [80, 20],
                },
                {
                    data: [70, 30],
                },
                {
                    data: [80, 20],
                },
                {
                    data: [90, 10],
                },
                {

                    data: [50, 50],
                },
                {
                    data: [40, 60],
                }
            ];

            // Loop untuk setiap chart
            chartIds.forEach(function(chartId, index) {
                var ctx = document.getElementById(chartId).getContext('2d');

                // Ambil data yang sesuai dari array chartData berdasarkan index
                var data = {
                    labels: ['Pemasukan Lain', 'Pengeluaran Lain'],
                    datasets: [{
                        data: chartData[index].data,
                        backgroundColor: ['#039855', 'rgba(226,253,244)'],
                        borderWidth: 1,
                        hoverOffset: 4
                    }]
                };

                // Opsi chart
                var options = {
                    responsive: true,
                    maintainAspectRatio: false, // Membuat chart lebih fleksibel dengan ukuran kontainer
                    plugins: {
                        legend: {
                            display: false // Nonaktifkan legenda, di-custom lewat HTML
                        }
                    }
                };

                // Inisialisasi chart baru
                new Chart(ctx, {
                    type: 'doughnut',
                    data: data,
                    options: options
                });
            });
        });
    </script>

    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#produkTerlaris').DataTable();
        });
    </script>
@endpush
