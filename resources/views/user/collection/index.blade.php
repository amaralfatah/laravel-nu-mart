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
        <div
            class="header-content header-style-two position-relative d-flex align-items-center justify-content-between">
            <div class="back-button">
                <a href="elements.html" class="text-dark"><svg width="32" height="32" viewbox="0 0 16 16"
                        class="bi bi-arrow-left-short" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z">
                        </path>
                    </svg>
                </a>
            </div>
            <div class="input-group ms-3" style="max-width: 100%; height: 44px;">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari">
            </div>

            <div class="navbar-content-wrapper d-flex align-items-center">
                <div class="d-flex align-items-center">
                    <a href="#" class="bi bi-cart ms-3 text-dark" style="font-size: 24px;"></a>
                    <a href="#" class="bi bi-list ms-3 text-dark" style="font-size: 24px;" id="affanNavbarToggler"></a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- <div class="page-content-wrapper"> -->
<div class="container bg-white pt-3">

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
