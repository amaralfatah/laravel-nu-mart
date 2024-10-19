@extends('layouts.app')
@section('title', 'dashboard - Nu Mart')

@section('content')
    <!-- / Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- / statistik -->
        <div class="row g-6 mb-3">
            <h3 class="fw-bold fs-1 text-black">Selamat datang kembali, Fahmy</h3>
            <!-- total uang hasil penjualan -->
            <div class="col-md-3 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Total Uang Hasil Penjualan</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 5000.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <!-- pendapatan bersih -->
            <div class="col-md-3 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pendapatan Bersih</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 2000.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <!-- Pengeluaran -->
            <div class="col-md-3 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pengeluaran</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 1000.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <!-- Uang Masuk Tunai -->
            <div class="col-md-3 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Uang Masuk Tunai</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 1000.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <!-- Uang Masuk Non Tunai -->
            <div class="col-md-3 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Uang Masuk Non Tunai</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 500.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <!-- Total Transaksi -->
            <div class="col-md-3 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Total Transaksi</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">720</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>

        </div>
        <!-- / statistik -->

        <!-- / chart penjualan -->
        <div class="card mb-5">
            <h5 class="card-header">Produk Terjual Bulan ini</h5>
            <div class="card-body">
                <canvas id="myChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <!-- / Content -->
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">
@endpush

@push('scripts')
    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/charts/chart.js"></script>


    <!-- chart produk terjual -->
    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13, 14', '15', '16', '17',
                    '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31'
                ],
                datasets: [{
                    label: 'Oktober',
                    data: Array.from({
                        length: 30
                    }, () => Math.floor(Math.random() * 50)), // Menghasilkan 30 angka acak antara 0 dan 20
                    borderWidth: 1,
                    backgroundColor: '#32D583'
                }]

            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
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
