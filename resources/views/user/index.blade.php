@extends('user.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{asset('affan/css/custom.css')}}">
@endpush

@push('head-scripts')

@endpush

@section('content')

<div class="header-demo-bg shadow-sm p-2">
    <div class="container">
        <!-- Header Content-->
        <div
            class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
            <div class="input-group" style="max-width: 100%; height: 44px;">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari">
            </div>
            <div class="d-flex align-items-center">
                <i class="bi bi-bell ms-3" style="font-size: 24px;"></i>
                <i class="bi bi-heart ms-3" style="font-size: 24px;"></i>
                <i class="bi bi-cart ms-3" style="font-size: 24px;"></i>
            </div>
        </div>
        <!-- # Header Six Layout End-->
    </div>
</div>

<!-- <div class="page-content-wrapper"> -->
<div class="container bg-white pt-3">
    <!-- Bagian Pencarian dan Ikon -->
    <!-- <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="input-group" style="max-width: 100%; height: 44px;">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari">
            </div>
            <div class="d-flex align-items-center">
                <i class="bi bi-bell ms-3" style="font-size: 24px;"></i>
                <i class="bi bi-heart ms-3" style="font-size: 24px;"></i>
                <i class="bi bi-cart ms-3" style="font-size: 24px;"></i>
            </div>
        </div> -->

    <div class="d-flex flex-column">
        <h4 class="fs-3 ">Koleksi</h4>
        <div class="mt-3">
            <!-- Menggunakan overflow-x-auto agar bisa discroll secara horizontal -->
            <div class="overflow-auto" style="white-space: nowrap; overflow-x: auto;">
                <div class="d-inline-flex pb-3">
                    <!-- Item 1 - Fashion -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-bag text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Fashion</span>
                    </div>
                    <!-- Item 2 - Fitness -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-heart text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Fitness</span>
                    </div>
                    <!-- Item 3 - Living -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-house text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Living</span>
                    </div>
                    <!-- Item 4 - Games -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-controller text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Games</span>
                    </div>
                    <!-- Item 5 - Stationery -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-pencil text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Stationery</span>
                    </div>
                    <!-- Item 6 - Beauty -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-brush text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Beauty</span>
                    </div>
                    <!-- Item 7 - Electronics -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-phone text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Electronics</span>
                    </div>
                    <!-- Item 8 - Books -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-book text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Books</span>
                    </div>
                    <!-- Item 9 - Toys -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-puzzle text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Toys</span>
                    </div>
                    <!-- Item 10 - Groceries -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-basket text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Groceries</span>
                    </div>
                    <!-- Item 11 - Travel -->
                    <div class="mx-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded d-flex justify-content-center align-items-center" style="background-color: #e9f9f1; width: 60px; height: 60px;">
                            <i class="bi bi-bicycle text-success" style="font-size: 24px;"></i>
                        </div>
                        <span class="mt-1 text-muted">Travel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="owl-carousel-two-wrapper mt-3">
        <div class="owl-carousel-two owl-carousel">
            <!-- Single Hero Slide-->
            <div class="single-hero-slide bg-img " style="background-image: url('{{ asset('affan/img/bg-img/1.jpg') }}')">
                <div class="slide-content h-100">
                    <h3 class="text-white">Bootstrap 5</h3>
                    <p class="text-white">Build fast, responsive sites with Bootstrap</p><a class="btn btn-creative btn-warning" href="#">Buy Now</a>
                </div>
            </div>
            <!-- Single Hero Slide-->
            <div class="single-hero-slide bg-img " style="background-image: url('{{ asset('affan/img/bg-img/2.jpg') }}')">
                <div class="slide-content h-100">
                    <h3 class="text-white">PWA Ready</h3>
                    <p class="text-white">Now only Rp22</p><a class="btn btn-creative btn-warning" href="#">Buy Now</a>
                </div>
            </div>
            <!-- Single Hero Slide-->
            <div class="single-hero-slide bg-img " style="background-image: url('{{ asset('affan/img/bg-img/3.jpg') }}')">
                <div class="slide-content h-100">
                    <h3 class="text-white">Unique Design</h3>
                    <p class="text-white">3 years warranty</p><a class="btn btn-creative btn-warning" href="#">Buy Now</a>
                </div>
            </div>
        </div>
        <!-- Do not remove this ID, this ID counts how many slides there are.-->
        <div id="totalowlDotsCount"></div>
    </div>

    <div class="d-flex flex-column mt-3">
        <h5 class="fs-3">Rekomendasi Untukmu</h5>
        <div class="mt-3">
            <!-- Top Products-->
            <div class="top-products-area">
                <div class="container">
                    <div class="row g-3">
                        <!-- Single Top Product Card-->
                        <div class="col-6 col-sm-4 col-lg-3">
                            <div class="card single-product-card">
                                <a class="product-thumbnail d-block" href="page-shop-details.html">
                                    <img class="bg-cover" src="{{ asset('affan') }}/img/bg-img/p1.jpg" alt="foto produk">
                                    <div class="pt-1 px-3 pb-3">

                                        <a class="product-title d-block text-truncate" href="page-shop-details.html">Wooden Tool</a>
                                        <p class="sale-price">Rp9.89<span>Rp13.42</span></p>
                                        <div class="d-flex flex-row gap-1">
                                            <img src="{{ asset('affan') }}/icons/star-circle.svg" alt="Star" style="width: 24px;">
                                            <span>4.8 <span>(120)</span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Single Top Product Card-->
                        <div class="col-6 col-sm-4 col-lg-3">
                            <div class="card single-product-card">
                                <a class="product-thumbnail d-block" href="page-shop-details.html">
                                    <img class="bg-cover" src="{{ asset('affan') }}/img/bg-img/p1.jpg" alt="foto produk">
                                    <div class="pt-1 px-3 pb-3">

                                        <a class="product-title d-block text-truncate" href="page-shop-details.html">Wooden Tool</a>
                                        <p class="sale-price">Rp9.89<span>Rp13.42</span></p>
                                        <div class="d-flex flex-row gap-1">
                                            <img src="{{ asset('affan') }}/icons/star-circle.svg" alt="Star" style="width: 24px;">
                                            <span>4.8 <span>(120)</span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Single Top Product Card-->
                        <div class="col-6 col-sm-4 col-lg-3">
                            <div class="card single-product-card">
                                <a class="product-thumbnail d-block" href="page-shop-details.html">
                                    <img class="bg-cover" src="{{ asset('affan') }}/img/bg-img/p1.jpg" alt="foto produk">
                                    <div class="pt-1 px-3 pb-3">

                                        <a class="product-title d-block text-truncate" href="page-shop-details.html">Wooden Tool</a>
                                        <p class="sale-price">Rp9.89<span>Rp13.42</span></p>
                                        <div class="d-flex flex-row gap-1">
                                            <img src="{{ asset('affan') }}/icons/star-circle.svg" alt="Star" style="width: 24px;">
                                            <span>4.8 <span>(120)</span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Single Top Product Card-->
                        <div class="col-6 col-sm-4 col-lg-3">
                            <div class="card single-product-card">
                                <a class="product-thumbnail d-block" href="page-shop-details.html">
                                    <img class="bg-cover" src="{{ asset('affan') }}/img/bg-img/p1.jpg" alt="foto produk">
                                    <div class="pt-1 px-3 pb-3">

                                        <a class="product-title d-block text-truncate" href="page-shop-details.html">Wooden Tool</a>
                                        <p class="sale-price">Rp9.89<span>Rp13.42</span></p>
                                        <div class="d-flex flex-row gap-1">
                                            <img src="{{ asset('affan') }}/icons/star-circle.svg" alt="Star" style="width: 24px;">
                                            <span>4.8 <span>(120)</span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Single Top Product Card-->
                        <div class="col-6 col-sm-4 col-lg-3">
                            <div class="card single-product-card">
                                <a class="product-thumbnail d-block" href="page-shop-details.html">
                                    <img class="bg-cover" src="{{ asset('affan') }}/img/bg-img/p1.jpg" alt="foto produk">
                                    <div class="pt-1 px-3 pb-3">

                                        <a class="product-title d-block text-truncate" href="page-shop-details.html">Wooden Tool</a>
                                        <p class="sale-price">Rp9.89<span>Rp13.42</span></p>
                                        <div class="d-flex flex-row gap-1">
                                            <img src="{{ asset('affan') }}/icons/star-circle.svg" alt="Star" style="width: 24px;">
                                            <span>4.8 <span>(120)</span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Single Top Product Card-->
                        <div class="col-6 col-sm-4 col-lg-3">
                            <div class="card single-product-card">
                                <a class="product-thumbnail d-block" href="page-shop-details.html">
                                    <img class="bg-cover" src="{{ asset('affan') }}/img/bg-img/p1.jpg" alt="foto produk">
                                    <div class="pt-1 px-3 pb-3">

                                        <a class="product-title d-block text-truncate" href="page-shop-details.html">Wooden Tool</a>
                                        <p class="sale-price">Rp9.89<span>Rp13.42</span></p>
                                        <div class="d-flex flex-row gap-1">
                                            <img src="{{ asset('affan') }}/icons/star-circle.svg" alt="Star" style="width: 24px;">
                                            <span>4.8 <span>(120)</span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- </div> -->



@endsection

@push('scripts')

@endpush
