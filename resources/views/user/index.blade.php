@extends('user.layouts.app') @section('title', 'Dashboard') @push('styles')
<link rel="stylesheet" href="{{ asset('affan/css/custom.css') }}" />
@endpush @push('head-scripts') @endpush @section('content')

<div class="header-area">
    <div class="container">
        <!-- Header Content -->
        <div
            class="header-content header-style-six position-relative d-flex align-items-center justify-content-between"
        >
            <!-- Search Input -->
            <div class="input-group flex-grow-1">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="text"
                    class="form-control border-start-0"
                    placeholder="Cari"
                    aria-label="Cari"
                />
            </div>

            <!-- Icon Group -->
            <div class="d-flex align-items-center ms-3">
                <i class="bi bi-bell text-dark"></i>
                <i class="bi bi-heart text-dark ms-3"></i>
                <i class="bi bi-cart text-dark ms-3"></i>
            </div>
        </div>
        <!-- # Header End-->
    </div>
</div>

<div class="page-content-wrapper">
    <div class="container bg-white pt-3 pb-5 mb-5">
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
            <h4 class="fs-6">Koleksi</h4>
            <div
                class="overflow-auto mt-3"
                style="white-space: nowrap; overflow-x: auto"
            >
                <div class="d-inline-flex pb-3">
                    <!-- Item 1 - Fashion -->
                    <a
                        href="{{ route('user.collections') }}"
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-bag text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Fashion</span>
                    </a>
                    <!-- Item 2 - Fitness -->
                    <div
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-heart text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Fitness</span>
                    </div>
                    <!-- Item 3 - Living -->
                    <div
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-house text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Living</span>
                    </div>
                    <!-- Item 4 - Games -->
                    <div
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-controller text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Games</span>
                    </div>
                    <!-- Item 5 - Stationery -->
                    <div
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-pencil text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Stationery</span>
                    </div>
                    <!-- Item 6 - Beauty -->
                    <div
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-brush text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Beauty</span>
                    </div>
                    <!-- Item 7 - Electronics -->
                    <div
                        class="mx-2 d-flex flex-column justify-content-center align-items-center"
                    >
                        <div
                            class="rounded d-flex justify-content-center align-items-center"
                            style="
                                background-color: #e9f9f1;
                                width: 48px;
                                height: 48px;
                            "
                        >
                            <i
                                class="bi bi-phone text-success"
                                style="font-size: 24px"
                            ></i>
                        </div>
                        <span class="mt-1 text-muted">Electronics</span>
                    </div>
                </div>
            </div>
        </div>

        <div
            id="carouselExampleIndicators"
            class="carousel slide mt-3"
            data-ride="carousel"
        >
            <ol class="carousel-indicators">
                <li
                    data-target="#carouselExampleIndicators"
                    data-slide-to="0"
                    class="active"
                ></li>
                <li
                    data-target="#carouselExampleIndicators"
                    data-slide-to="1"
                ></li>
                <li
                    data-target="#carouselExampleIndicators"
                    data-slide-to="2"
                ></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <a href="{{ route('user.promos') }}">
                        <img
                            src="{{ asset('affan/img/bg-img/2.jpg') }}"
                            class="d-block w-100 rounded-lg"
                            alt="..."
                            style="max-height: 150px; object-fit: cover"
                        />
                    </a>
                </div>
                <div class="carousel-item">
                    <a href="{{ route('user.promos') }}">
                        <img
                            src="{{ asset('affan/img/bg-img/1.jpg') }}"
                            class="d-block w-100 rounded-lg"
                            alt="..."
                            style="max-height: 150px; object-fit: cover"
                        />
                    </a>
                </div>
                <div class="carousel-item">
                    <a href="{{ route('user.promos') }}">
                        <img
                            src="{{ asset('affan/img/bg-img/3.jpg') }}"
                            class="d-block w-100 rounded-lg"
                            alt="..."
                            style="max-height: 150px; object-fit: cover"
                        />
                    </a>
                </div>
            </div>
            <button
                class="carousel-control-prev"
                type="button"
                data-target="#carouselExampleIndicators"
                data-slide="prev"
            >
                <span
                    class="carousel-control-prev-icon"
                    aria-hidden="true"
                ></span>
                <span class="sr-only">Previous</span>
            </button>
            <button
                class="carousel-control-next"
                type="button"
                data-target="#carouselExampleIndicators"
                data-slide="next"
            >
                <span
                    class="carousel-control-next-icon"
                    aria-hidden="true"
                ></span>
                <span class="sr-only">Next</span>
            </button>
        </div>

        <div class="d-flex flex-column mt-3">
            <h5 class="fs-6">Rekomendasi Untukmu</h5>
            <!-- Top Products-->
            <div class="top-products-area mt-3">
                <div class="row g-3">
                    <?php for ($i = 1; $i <= 9; $i++) { ?>
                    <div class="col-6 col-sm-6 col-lg-3">
                        <x-user-product-card
                            title="Nama Produk {{ $i + 1 }}"
                            salePrice="{{ rand(5000, 15000) }}"
                            originalPrice="{{ rand(10000, 20000) }}"
                            rating="{{ rand(45, 50) / 10 }}"
                            ratingCount="{{ rand(50, 200) }}"
                            imageUrl="{{ asset('affan/img/bg-img/p' . rand(1, 5) . '.jpg') }}"
                            link="{{ route('user.product-details') }}"
                        />
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection @push('scripts')
<script
    src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"
></script>
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"
></script>
@endpush
