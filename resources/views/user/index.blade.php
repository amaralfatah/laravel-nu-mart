@extends('user.layouts.app')
@section('title', 'Dashboard')
@push('styles')
    <style>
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
    @endpush @push('head-scripts')
    @endpush @section('content')

    <div class="header-area container">
        <div class="container">
            <!-- Header Content -->
            <div class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
                <!-- Search Input -->
                <div class="input-group flex-grow-1">
                    <span class="input-group-text border-end-0 bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari" />
                </div>

                <!-- Icon Group -->
                <div class="d-flex align-items-center ms-3">
                    <a href="{{ route('user.notifications') }}" class="bi bi-bell text-dark"></a>
                    <a href="{{ route('user.favorites') }}" class="bi bi-heart text-dark ms-3"></a>
                    <a href="{{ route('user.carts') }}">
                        <i class="bi bi-cart text-dark ms-3"></i>
                    </a>
                </div>
            </div>
            <!-- # Header End-->
        </div>
    </div>

    <div class="page-content-wrapper">
        <div class="container bg-white">
            <!-- Category Section -->
            <div class="d-flex flex-column pt-4">
                <h4 class="fs-6 fw-bold">Koleksi</h4>
                <div class="overflow-auto mt-3"
                    style="white-space: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none;">
                    <div class="d-inline-flex ">
                        <!-- Item 1 - Fashion -->
                        <a href="{{ route('user.collections') }}" class="mx-2 text-center">
                            <div class="d-flex justify-content-center align-items-center rounded-lg bg-soft-green"
                                style="width: 55px; height: 55px;">
                                <img src="http://127.0.0.1:8000/sneat/assets/img/avatars/default.jpg" alt="gambar produk"
                                    class="rounded" width="35px">
                            </div>
                            <span class="mt-1 text-muted" style="font-size: 12px;">Fashion</span>
                        </a>
                        <!-- Item 2 - Fitness -->
                        <a href="{{ route('user.collections') }}" class="mx-2 text-center">
                            <div class="d-flex justify-content-center align-items-center rounded-lg bg-soft-green"
                                style="width: 55px; height: 55px;">
                                <i class="bi bi-heart text-primary" style="font-size: 24px;"></i>
                            </div>
                            <span class="mt-1 text-muted" style="font-size: 12px;">Fitness</span>
                        </a>
                        <!-- Item 3 - Living -->
                        <a href="{{ route('user.collections') }}" class="mx-2 text-center">
                            <div class="d-flex justify-content-center align-items-center rounded-lg bg-soft-green"
                                style="width: 55px; height: 55px;">
                                <i class="bi bi-house text-primary" style="font-size: 24px;"></i>
                            </div>
                            <span class="mt-1 text-muted" style="font-size: 12px;">Living</span>
                        </a>
                        <!-- Item 4 - Games -->
                        <a href="{{ route('user.collections') }}" class="mx-2 text-center">
                            <div class="d-flex justify-content-center align-items-center rounded-lg bg-soft-green"
                                style="width: 55px; height: 55px;">
                                <i class="bi bi-controller text-primary" style="font-size: 24px;"></i>
                            </div>
                            <span class="mt-1 text-muted" style="font-size: 12px;">Games</span>
                        </a>
                        <!-- Additional items -->
                        <a href="{{ route('user.collections') }}" class="mx-2 text-center">
                            <div class="d-flex justify-content-center align-items-center rounded-lg bg-soft-green"
                                style="width: 55px; height: 55px;">
                                <i class="bi bi-pencil text-primary" style="font-size: 24px;"></i>
                            </div>
                            <span class="mt-1 text-muted" style="font-size: 12px;">Stationery</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Carousel Section -->
            <div id="carouselExampleIndicators" class="carousel slide mt-3" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner rounded-lg shadow-sm">
                    <div class="carousel-item active">
                        <a href="{{ route('user.promos') }}">
                            <img src="{{ asset('affan/img/bg-img/4.jpg') }}" class="d-block w-100" alt="Promo 1"
                                style="max-height: 150px; object-fit: cover;">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="{{ route('user.promos') }}">
                            <img src="{{ asset('affan/img/bg-img/5.jpg') }}" class="d-block w-100" alt="Promo 2"
                                style="max-height: 150px; object-fit: cover;">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="{{ route('user.promos') }}">
                            <img src="{{ asset('affan/img/bg-img/3.jpg') }}" class="d-block w-100" alt="Promo 3"
                                style="max-height: 150px; object-fit: cover;">
                        </a>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-target="#carouselExampleIndicators"
                    data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-target="#carouselExampleIndicators"
                    data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </button>
            </div>

            <!-- Recommendations Section -->
            <div class="d-flex flex-column mt-4">
                <h5 class="fs-6 fw-bold">Rekomendasi Untukmu</h5>
                <div class="top-products-area mt-3">
                    <div class="row g-3">
                        @for ($i = 1; $i <= 8; $i++)
                            <div class="col-6 col-sm-6 col-lg-3">
                                <x-user-product-card id="{{ 'produk' . $i }}" title="Nama Produk {{ $i + 1 }}"
                                    salePrice="{{ rand(5000, 15000) }}" originalPrice="{{ rand(10000, 20000) }}"
                                    rating="{{ rand(45, 50) / 10 }}" ratingCount="{{ rand(50, 200) }}"
                                    imageUrl="{{ asset('affan/img/bg-img/p' . rand(1, 6) . '.jpg') }}"
                                    link="{{ route('user.products.show') }}" :isFavorite="true" />
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- content --}}
            <div class="row mb-4 mt-4">
                <h5 class="fs-6 fw-bold">Info Terbaru</h5>
                <div class="col-12 mt-3">
                    @for ($i = 0; $i < 1; $i++)
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="{{ asset('affan/img/bg-img/' . rand(1, 28) . '.jpg') }}"
                                        class="img-fluid rounded-start w-100" alt="Content Image"
                                        style="height: 180px; object-fit:cover;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <!-- Author and Date -->
                                        <p class="card-text text-muted">
                                            <small class="text-muted">Olivia Rhye • 20 Jan 2024</small>
                                        </p>
                                        <!-- Title -->
                                        <h5 class="card-title">UX review presentations</h5>
                                        <!-- Description -->
                                        <p class="card-text">
                                            How do you create compelling presentations that wow your colleagues?
                                            <span class="read-more-content">
                                                In this article, we will explore some tips and tricks to make your
                                                presentations
                                                more impactful...
                                            </span>
                                            <span class="read-more-btn">Baca selengkapnya</span>
                                        </p>
                                        <!-- Interaction Buttons -->
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light-purple px-2"
                                                style="border-radius: 20px; background-color: #f7f3ff; color:#6941C6;">
                                                110 Suka
                                            </span>
                                            <span class="badge bg-light-blue px-2"
                                                style="border-radius: 20px; background-color: #edf2ff; color:#3538CD;">
                                                89 Komentar
                                            </span>
                                            <span class="badge bg-light-red px-2"
                                                style="border-radius: 20px; background-color: #fef3f2; color:#C11574;">
                                                12 Dibagikan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-3 mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <iframe width="100%" height="185"
                                        src="https://www.youtube.com/embed/ly36kn0ug4k?si=tBpjqhAOXUxLsZVs"
                                        title="YouTube video player" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <!-- Author and Date -->
                                        <p class="card-text text-muted">
                                            <small class="text-muted">Olivia Rhye • 20 Jan 2024</small>
                                        </p>
                                        <!-- Title -->
                                        <h5 class="card-title">UX review presentations</h5>
                                        <!-- Description -->
                                        <p class="card-text">
                                            How do you create compelling presentations that wow your colleagues?
                                            <span class="read-more-content">
                                                In this article, we will explore some tips and tricks to make your
                                                presentations more impactful...
                                            </span>
                                            <span class="read-more-btn">Baca selengkapnya</span>
                                        </p>
                                        <!-- Interaction Buttons -->
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light-purple px-2"
                                                style="border-radius: 20px; background-color: #f7f3ff; color:#6941C6;">
                                                110 Suka
                                            </span>
                                            <span class="badge bg-light-blue px-2"
                                                style="border-radius: 20px; background-color: #edf2ff; color:#3538CD;">
                                                89 Komentar
                                            </span>
                                            <span class="badge bg-light-red px-2"
                                                style="border-radius: 20px; background-color: #fef3f2; color:#C11574;">
                                                12 Dibagikan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

    </div>

    @endsection @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>
@endpush
