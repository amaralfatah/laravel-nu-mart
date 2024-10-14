@extends('user.layouts.app')
@section('title', 'Transaction')

@push('styles')
<style>
.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.nav-tabs {
    overflow-x: auto;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    /* Firefox */
}

.nav-tabs::-webkit-scrollbar {
    display: none;
    /* Safari dan Chrome */
}
</style>
@endpush

@section('content')
<div class="header-area container">
    <div class="container">
        <!-- Header Content -->
        <div
            class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
            <!-- Search Input -->
            <div class="input-group flex-grow-1">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari" />
            </div>

            <!-- Icon Group -->
            <div class="d-flex align-items-center ms-3">
                <i class="bi bi-bell text-dark"></i>
                <i class="bi bi-heart text-dark ms-3"></i>
                <a href="{{ route('user.carts') }}">
                    <i class="bi bi-cart text-dark ms-3"></i>
                </a>
            </div>
        </div>
        <!-- # Header End-->
    </div>
</div>

<div class="page-content-wrapper">
    <div class="container bg-white p-3 mb-5" style="min-height: 90vh;">
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-4 d-flex flex-nowrap overflow-auto">
            <li class="nav-item">
                <a class="nav-link active" href="#tab-belum-bayar" data-toggle="tab">Belum Bayar</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab-dikemas" data-toggle="tab">Dikemas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab-dikirim" data-toggle="tab">Dikirim</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab-selesai" data-toggle="tab">Selesai</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab-pengembalian" data-toggle="tab">Pengembalian</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab-dibatalkan" data-toggle="tab">Dibatalkan</a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content-wrapper border-0">
            <div id="tab-belum-bayar" class="tab-content active border-0">
                <x-user-card-payment image="{{asset('affan/img/bg-img/p3.jpg')}}" status="Belum Bayar"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-danger" total="144490" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
                <x-user-card-payment image="{{asset('affan/img/bg-img/p3.jpg')}}" status="Belum Bayar"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-danger" total="144490" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
            </div>
            <div id="tab-dikemas" class="tab-content border-0">
                <x-user-card-payment image="{{asset('affan/img/bg-img/p5.jpg')}}" status="Dikemas"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-warning" total="90500" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
            </div>
            <div id="tab-dikirim" class="tab-content border-0">
                <x-user-card-payment image="{{asset('affan/img/bg-img/p4.jpg')}}" status="Dikirim"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-warning" total="20000" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
            </div>
            <div id="tab-selesai" class="tab-content border-0">
                <x-user-card-payment image="{{asset('affan/img/bg-img/p6.jpg')}}" status="Selesai"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-primary" total="14000" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
            </div>
            <div id="tab-pengembalian" class="tab-content active border-0">
                <x-user-card-payment image="{{asset('affan/img/bg-img/p3.jpg')}}" status="Pengembalian"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-danger" total="144490" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
            </div>
            <div id="tab-dibatalkan" class="tab-content active border-0">
                <x-user-card-payment image="{{asset('affan/img/bg-img/p6.jpg')}}" status="Dibatalkan"
                    date="08 Okt 2024, 10:35 WIB" badgeClass="text-danger" total="144490" route="#"
                    name="Premium Quality" variant="XL" price="70550" />
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
</script>
<script>
$(document).ready(function() {
    $('.nav-tabs .nav-link').on('click', function(e) {
        e.preventDefault();

        // Hapus class active dari semua tab dan konten
        $('.nav-tabs .nav-link').removeClass('active');
        $('.tab-content').removeClass('active');

        // Tambah class active ke tab yang diklik dan kontennya
        $(this).addClass('active');

        $($(this).attr('href')).addClass('active');
    });
});
</script>
@endpush