@extends('user.layouts.sub-app') @section('title', 'Koleksi') @push('styles')
<link rel="stylesheet" href="{{ asset('affan/css/custom.css') }}" />
@endpush @push('head-scripts') @endpush @section('content')

<div class="header-area container">
    <div class="container">
        <div
            class="header-content position-relative d-flex align-items-center justify-content-between"
        >
            <!-- Back Button -->
            <div class="back-button">
                <a href="{{ route('user.dashboard') }}" class="text-dark">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </div>

            <!-- Search Input -->
            <div class="input-group ms-3 flex-grow-1">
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

            <!-- Navbar Content -->
            <div class="navbar-content-wrapper d-flex align-items-center">
                <a
                    href="#"
                    class="bi bi-cart ms-3 text-dark"
                    style="font-size: 1.2rem"
                ></a>
                <a
                    href="#"
                    class="bi bi-list ms-3 text-dark"
                    id="affanNavbarToggler"
                    style="font-size: 1.2rem"
                ></a>
            </div>
        </div>
    </div>
</div>

<div class="mt-5">
    <div class="container bg-white py-1 pb-5">
        <div class="d-flex flex-column mt-2">
            <h5 class="fs-5">Koleksi</h5>
            <ul
                class="nav nav-tabs mt-2 border-0"
                id="kategoriTab"
                role="tablist"
            >
                @foreach (['fashion' => 'Fashion', 'fitness' => 'Fitness',
                'living' => 'Living', 'games' => 'Games'] as $id => $label)
                <li class="nav-item">
                    <a
                        class="nav-link {{ $loop->first ? 'active' : '' }}"
                        id="{{ $id }}-tab"
                        data-toggle="tab"
                        href="#{{ $id }}"
                        role="tab"
                        aria-controls="{{ $id }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        >{{ $label }}</a
                    >
                </li>
                @endforeach
            </ul>

            <div class="tab-content py-3" id="kategoriTabContent">
                @foreach (['fashion' => 'p1.jpg', 'fitness' => 'p2.jpg',
                'living' => 'p3.jpg', 'games' => 'p4.jpg'] as $category =>
                $image)
                <div
                    class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                    id="{{ $category }}"
                    role="tabpanel"
                    aria-labelledby="{{ $category }}-tab"
                >
                    <div class="top-products-area">
                        <div class="container">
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
                                        link="{{
                                            route('user.product-details')
                                        }}"
                                    />
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<div class="w-100 h-100 bg-pink"></div>
@endsection @push('scripts')
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@endpush
