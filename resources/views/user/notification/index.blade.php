@extends('user.layouts.sub-app')
@section('title', 'Detail Produk')
@push('styles')
@endpush
@push('head-scripts')
@endpush

@section('content')

    <!-- resources/views/components/user-header-back-title.blade.php -->
    <x-user-header-back-title :backUrl="route('user.dashboard')" :title="__('Notifikasi')" />

    <div class="container custom-container bg-white p-3" style="min-height: 95vh;">
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-4 d-flex flex-nowrap overflow-auto">
            <li class="nav-item">
                <a class="nav-link active" href="#semua" data-toggle="tab">Semua</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#transaksi" data-toggle="tab">Dikemas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#info" data-toggle="tab">Dikirim</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#promo" data-toggle="tab">Selesai</a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content border-0">
            <div id="semua" class="tab-pane fade  show active">
                <div class="my-3">
                    <span class="fw-bold mb-3">Hari Ini</span>
                    <!-- card item -->
                    <div class="border-bottom d-flex justify-content-between p-3">
                        <div class="d-flex flex-row gap-3">
                            <img src="{{ asset('affan/img/bg-img/p3.jpg') }}" class="rounded-lg "
                                style="max-width: 46px; object-fit: cover;" alt="Produk">
                            <div class="d-flex flex-column">
                                <span class="fw-bold">Pesananmu dalam perjalanan</span>
                                <span class="text-secondary fs-14px">Nama barang, qty, harga</span>
                            </div>
                        </div>
                        <a href="#" class="text-primary fs-14px">Lacak</a>
                    </div>
                    <!-- # card item -->
                </div>
                <div class="my-3">
                    <span class="fw-bold mb-3">Kemarin</span>
                    <!-- card item -->
                    <div class="border-bottom d-flex justify-content-between p-3">
                        <div class="d-flex flex-row gap-3 align-items-center">
                            <i class="bi bi-exclamation-circle text-dark " style="font-size: 36px"></i>
                            <div class="d-flex flex-column">
                                <span class="fw-bold">Top Up E-wallet Successfully!</span>
                                <span class="text-secondary fs-14px">You have top up your e-wallet.</span>
                            </div>
                        </div>
                        <a href="#" class="text-primary fs-14px"></a>
                    </div>
                    <!-- # card item -->
                </div>
            </div>

            <div id="transaksi" class="tab-pane fade">
                <div class="my-3">
                    <span class="fw-bold mb-3">Hari Ini</span>
                    <!-- card item -->
                    <div class="border-bottom d-flex justify-content-between p-3">
                        <div class="d-flex flex-row gap-3">
                            <img src="{{ asset('affan/img/bg-img/p2.jpg') }}" class="rounded-lg"
                                style="max-width: 46px; object-fit: cover;" alt="Produk">
                            <div class="d-flex flex-column">
                                <span class="fw-bold">Pesananmu dalam perjalanan</span>
                                <span class="text-secondary fs-14px">Nama barang, qty, harga</span>
                            </div>
                        </div>
                        <a href="#" class="text-primary fs-14px">Lacak</a>
                    </div>
                </div>
            </div>

            <div id="info" class="tab-pane fade">
                <div class="my-3">
                    <span class="fw-bold mb-3">Hari Ini</span>
                    <!-- card item -->
                    <div class="border-bottom d-flex justify-content-between p-3">
                        <div class="d-flex flex-row gap-3">
                            <img src="{{ asset('affan/img/bg-img/p3.jpg') }}" class="rounded-lg"
                                style="max-width: 46px; object-fit: cover;" alt="Produk">
                            <div class="d-flex flex-column">
                                <span class="fw-bold">Pesananmu dalam perjalanan</span>
                                <span class="text-secondary fs-14px">Nama barang, qty, harga</span>
                            </div>
                        </div>
                        <a href="#" class="text-primary fs-14px">Lacak</a>
                    </div>
                </div>
            </div>

            <div id="promo" class="tab-pane fade">
                <div class="my-3">
                    <span class="fw-bold mb-3">Hari Ini</span>
                    <!-- card item -->
                    <div class="border-bottom d-flex justify-content-between p-3">
                        <div class="d-flex flex-row gap-3">
                            <img src="{{ asset('affan/img/bg-img/p4.jpg') }}" class="rounded-lg"
                                style="max-width: 46px; object-fit: cover;" alt="Produk">
                            <div class="d-flex flex-column">
                                <span class="fw-bold">Pesananmu dalam perjalanan</span>
                                <span class="text-secondary fs-14px">Nama barang, qty, harga</span>
                            </div>
                        </div>
                        <a href="#" class="text-primary fs-14px">Lacak</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.nav-tabs a').click(function() {
                $(this).tab('show');
            });
        });
    </script>
@endpush
