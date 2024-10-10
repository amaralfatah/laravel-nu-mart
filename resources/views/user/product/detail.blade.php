@extends('user.layouts.app') @section('title', 'Detail Produk') @push('styles')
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

<div class="container bg-white py-1 pb-5 mb-4">
    <div class="d-flex flex-column mt-2">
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
                            src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                            class="d-block w-100 rounded-lg"
                            alt="..."
                            style="max-height: 400px; object-fit: cover"
                        />
                    </a>
                </div>
                <div class="carousel-item">
                    <a href="{{ route('user.promos') }}">
                        <img
                            src="{{ asset('affan/img/bg-img/p2.jpg') }}"
                            class="d-block w-100 rounded-lg"
                            alt="..."
                            style="max-height: 400px; object-fit: cover"
                        />
                    </a>
                </div>
                <div class="carousel-item">
                    <a href="{{ route('user.promos') }}">
                        <img
                            src="{{ asset('affan/img/bg-img/p3.jpg') }}"
                            class="d-block w-100 rounded-lg"
                            alt="..."
                            style="max-height: 400px; object-fit: cover"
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
