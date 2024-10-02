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
                        <div class="badge bg-label-success d-flex justify-content-between align-items-center mb-2 p-2">
                            <small>Pesanan Masuk</small>
                            <small>20</small>
                        </div>
                        <div class="badge bg-label-warning d-flex justify-content-between align-items-center mb-2 p-2">
                            <small>Pembelian dari pemasok</small>
                            <small>14</small>
                        </div>
                        <div class="badge bg-label-danger d-flex justify-content-between align-items-center p-2">
                            <small>Stok menipis</small>
                            <small>8</small>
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
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <!-- / table produk terlaris -->
        <div class="card mt-5">
            <h5 class="card-header">Produk Terlaris</h5>
            <div class="table-responsive text-nowrap">
                <table class="table-striped table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Pemasok</th>
                            <th>Terjual</th>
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
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $bestSelling->imgProduct }}"
                                        alt="gambar produk" class="rounded-circle" width="35px">
                                    <span>{{ $bestSelling->nameProduct }}</span>
                                </td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $bestSelling->imgProfile }}"
                                        alt="foto profil pemasok" class="rounded-circle" width="35px">
                                    <span>{{ $bestSelling->supplier }}</span>
                                </td>
                                <td>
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
        <!-- / table produk terlaris -->

    </div>
    <!-- / Content -->
@endsection

@push('scripts')
    <!-- Page JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                datasets: [{
                    label: 'produk',
                    data: [12, 17, 3, 5],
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
@endpush
