@extends('layouts.app')
@section('title', 'dashboard - Nu Mart')

@section('content')
    <!-- / Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- / statistik -->
        <div class="row g-6 mb-5">
            <h3 class="fw-bold fs-1 text-black">Selamat datang kembali, Fahmy</h3>
            <div class="col-md-12 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Total Barang Terjual</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">2,420</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Total Pemasukan</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 5000.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-lg-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Perlu untuk dilakukan</h5>
                        <div
                            class="badge bg-label-order-finish-custom rounded-pill d-flex justify-content-between align-items-center mb-2 p-2">
                            <small>Pesanan Masuk</small>
                            <span class="badge bg-white text-secondary rounded-pill ms-1">230</span>
                        </div>
                        <div
                            class="badge bg-label-order-waiting-custom rounded-pill d-flex justify-content-between align-items-center mb-2 p-2">
                            <small>Pembelian dari pemasok</small>
                            <span class="badge bg-white text-secondary rounded-pill ms-1">200</span>
                        </div>
                        <div
                            class="badge rounded-pill bg-label-danger d-flex justify-content-between align-items-center p-2">
                            <small>Stok menipis</small>
                            <span class="badge bg-white text-secondary rounded-pill ms-1">4</span>
                        </div>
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

        <!-- / table produk terlaris -->
        <div class="card mt-5">
            <h5 class="card-header">Produk Terlaris</h5>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="produkTerlaris">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Pemasok</th>
                                <th class="text-start">Terjual</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @php
                                $no = 1;

                            @endphp
                            @forelse ($bestSellings as $bestSelling)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('sneat') }}/assets/img/avatars/{{ $bestSelling->imgProduct }}"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">{{ $bestSelling->nameProduct }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $bestSelling->imgProfile }}"
                                            alt="foto profil pemasok" class="rounded-circle" width="35px">
                                        <span>{{ $bestSelling->supplier }}</span>
                                    </td>
                                    <td class="text-start"> <!-- Tambahkan text-start disini -->
                                        <span>{{ $bestSelling->sold }}</span>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <p class="text-center">Tidak ada data</p>
                                    </td>
                                </tr>
                            @endforelse


                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- / table produk terlaris -->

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
