@extends('user.layouts.app') @section('title', 'Koleksi') @push('styles')
<link rel="stylesheet" href="{{ asset('affan/css/custom.css') }}" />
@endpush @push('head-scripts') @endpush @section('content')

<div class="container header-demo-bg shadow-sm p-2">
    <div class="container">
        <div
            class="header-content header-style-two position-relative d-flex align-items-center justify-content-between"
        >
            <div class="back-button">
                <a href="{{ route('user.dashboard') }}" class="text-dark">
                    <svg
                        width="32"
                        height="32"
                        viewBox="0 0 16 16"
                        class="bi bi-arrow-left-short"
                        fill="currentColor"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"
                        ></path>
                    </svg>
                </a>
            </div>

            <div
                class="input-group ms-3"
                style="max-width: 100%; max-height: 100%"
            >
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

            <div class="navbar-content-wrapper d-flex align-items-center">
                <div class="d-flex align-items-center">
                    <a
                        href="#"
                        class="bi bi-cart ms-3 text-dark"
                        style="font-size: 24px"
                    ></a>
                    <a
                        href="#"
                        class="bi bi-list ms-3 text-dark"
                        style="font-size: 24px"
                        id="affanNavbarToggler"
                    ></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container bg-white py-1 pb-5">
    <div class="d-flex flex-column mt-2">
        <h5 class="fs-5">Koleksi</h5>
        <ul class="nav nav-tabs mt-2 border-0" id="kategoriTab" role="tablist">
            @foreach (['fashion' => 'Fashion', 'fitness' => 'Fitness', 'living'
            => 'Living', 'games' => 'Games'] as $id => $label)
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
            @foreach (['fashion' => 'p1.jpg', 'fitness' => 'p2.jpg', 'living' =>
            'p3.jpg', 'games' => 'p4.jpg'] as $category => $image)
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
                            <x-user-product-card
                                title="Nama Produk {{ $i + 1 }}"
                                salePrice="{{ rand(5000, 15000) }}"
                                originalPrice="{{ rand(10000, 20000) }}"
                                rating="{{ rand(45, 50) / 10 }}"
                                ratingCount="{{ rand(50, 200) }}"
                                imageUrl="{{ asset('affan/img/bg-img/p' . rand(1, 5) . '.jpg') }}"
                                link="page-shop-details.html"
                            />
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection @push('scripts')
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@endpush
