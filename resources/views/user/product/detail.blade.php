@extends('user.layouts.sub-app') @section('title', 'Detail Produk')
@push('styles') @endpush @push('head-scripts') @endpush @section('content')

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

<div class="page-content-wrapper">
    <div class="container bg-white py-1 pb-5">
        <div class="col mt-2">
            <!-- Product Carousel -->
            <x-user-product-carousel
                :images="['affan/img/bg-img/p1.jpg', 'affan/img/bg-img/p2.jpg', 'affan/img/bg-img/p3.jpg']"
            />

            <!-- Product Price -->
            <div class="d-flex justify-content-between mt-4">
                <div class="d-flex justify-content-start align-items-center">
                    <span
                        class="text-muted me-2"
                        style="text-decoration: line-through; font-size: 14px"
                        >Rp 26.000</span
                    >
                    <span class="fs-5 text-dark fw-bold">Rp 40.000</span>
                </div>
                <div
                    class="d-flex justify-content-end align-items-center gap-1"
                >
                    <span class="fw-bold text-dark" style="font-size: 12px"
                        >1,2RB Terjual</span
                    >
                    <img src="{{ asset('affan/icons/dot.svg') }}" alt="dot" />
                    <i class="bi bi-heart" style="font-size: 20px"></i>
                </div>
            </div>

            <!-- Product Name -->
            <div class="col mt-2">
                <span class="fs-6 text-muted">John Lewis ANYDAY</span>
                <h5 class="fs-4">Long Sleeve Overshirt, Khaki, 6</h5>
            </div>

            <!-- Product Variants -->
            <div class="col">
                <div class="d-flex justify-content-between">
                    <div
                        class="d-flex justify-content-start align-items-center"
                    >
                        <p>3 warna</p>
                        <p>,&nbsp;</p>
                        <p>2 ukuran</p>
                    </div>
                    <div class="d-flex justify-content-end align-items-center">
                        <i class="bi bi-chevron-right fs-4"></i>
                    </div>
                </div>
                <div
                    class="d-flex justify-content-start align-items-center gap-1"
                >
                    <span
                        class="badge rounded-pill bg-soft-green text-primary fw-light"
                        style="padding: 6px"
                    >
                        <img
                            class="rounded-circle"
                            style="max-width: 16px"
                            src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                            alt=""
                        />&nbsp;Merah
                    </span>
                    <span
                        class="badge rounded-pill bg-soft-green text-primary fw-light"
                        style="padding: 6px"
                    >
                        <img
                            class="rounded-circle"
                            style="max-width: 16px"
                            src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                            alt=""
                        />&nbsp;Kuning
                    </span>
                    <span
                        class="badge rounded-pill bg-soft-green text-primary fw-light"
                        style="padding: 6px"
                    >
                        <img
                            class="rounded-circle"
                            style="max-width: 16px"
                            src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                            alt=""
                        />&nbsp;Hijau
                    </span>
                </div>
            </div>

            <!-- Product Testimoni -->
            <div class="d-flex flex-row mt-3 justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-6 fw-bold text-dark">Ulasan Pembeli</span>
                    <img src="{{ asset('affan/icons/dot.svg') }}" alt="dot" />
                    <i class="bi bi-star-fill text-warning"></i>
                    <span class="fs-6 fw-normal text-dark">4.5</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a
                        href="{{ route('user.buyer-reviews') }}"
                        class="fw-bolder text-primary"
                        style="font-size: 12px"
                        >Lihat Semua</a
                    >
                </div>
            </div>

            <!-- Buyser Testimoni -->
            <div class="col mt-3">
                <div class="d-flex gap-2">
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                </div>
                <div class="mt-3">
                    <p>Varian : <span>Hitam - XL</span></p>
                    <p>
                        I have been using ShopSnap for a while now, and I'm
                        impressed with the wide range of products available.
                    </p>
                </div>
                <div class="mt-3 d-flex gap-3">
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                </div>
                <div class="mt-3">
                    <p>Shipon Hossain, 10 Mar 2024</p>
                </div>
            </div>

            <!-- Product Detail -->
            <div class="col mt-3">
                <div class="row">
                    <span class="fs-6 fw-bold text-dark">Detail Produk</span>
                </div>
                <div class="row mt-2">
                    <div class="col-4">
                        <p class="fw-normal" style="font-size: 12px">Koleksi</p>
                    </div>
                    <div class="col-8">
                        <p
                            class="fw-bolder text-primary"
                            style="font-size: 14px"
                        >
                            Fashion
                        </p>
                    </div>
                </div>
            </div>

            <!-- Product Description -->
            <div class="col mt-3">
                <div class="row">
                    <span class="fs-6 fw-bold text-dark">Deskripsi Produk</span>
                </div>
                <div class="row">
                    <p>
                        Boba etiam ut bulla tea est potus dilectus singulari
                        compositione saporum et textuum, quae in Taiwan annis
                        1980 orta sunt. Boba refert ad pilas masticas tapiocas
                        in fundo potus inventas, quae typice lacte tea nigro
                        sapiuntur. Boba phaenomenon...
                        <a href="#" class="fw-bolder text-primary"
                            >Baca Selengkapnya</a
                        >
                    </p>
                </div>
            </div>

            <!-- Jasa Kirim -->
            <div class="mt-3 d-flex justify-content-between">
                <div
                    class="d-flex justify-content-start flex-row align-items-center gap-2 p-0"
                >
                    <img
                        src="{{ asset('affan/icons/car_cargo.svg') }}"
                        alt="car cargo"
                        style="width: 22px; height: 18px"
                    />
                    <div class="d-flex flex-column">
                        <span
                            class="p-0 fw-bold text-dark"
                            style="font-size: 14px"
                            >JNT Express (Rp 0)</span
                        >
                        <span class="p-0 fw-light" style="font-size: 14px"
                            >Estimasi tiba 6-9 Okt</span
                        >
                    </div>
                </div>
                <div class="d-flex justify-content-end align-items-center">
                    <i class="bi bi-chevron-right fs-4"></i>
                </div>
            </div>

            <hr class="dashed-line mt-4" />

            <!-- Rekomendasi Untukmu -->
            <div class="d-flex flex-column mt-4">
                <h5 class="fs-6">Rekomendasi Untukmu</h5>
                <!-- Top Products-->
                <div class="top-products-area mt-3">
                    <div class="row g-2">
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

    <!-- Footer -->
    <div class="container footer-nav-area" id="footerNav" style="height: 64px">
        <div class="container">
            <div
                class="footer-nav position-relative d-flex justify-content-center align-items-center"
            >
                <div
                    class="container d-flex justify-content-between align-items-center gap-3"
                >
                    <!-- Tombol chat -->
                    <a
                        class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                        style="width: 40px; height: 40px"
                    >
                        <i
                            class="bi bi-chat"
                            style="width: 20px; height: 20px"
                        ></i>
                    </a>
                    <!-- Tombol keranjang -->
                    <a
                        class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                        style="width: 40px; height: 40px"
                    >
                        <i
                            class="bi bi-cart"
                            style="width: 20px; height: 20px"
                        ></i>
                    </a>
                    <!-- Tombol Beli Langsung -->
                    <button class="btn btn-primary flex-grow-1">
                        Beli Sekarang
                    </button>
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
