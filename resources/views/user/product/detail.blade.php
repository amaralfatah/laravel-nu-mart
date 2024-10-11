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
        <!-- Product Carousel -->
        <div class="col mt-2">
            <x-user-product-carousel
                :images="['affan/img/bg-img/p1.jpg', 'affan/img/bg-img/p2.jpg', 'affan/img/bg-img/p3.jpg']"
            />
        </div>

        <!-- Product Price and Sold Count -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="d-flex align-items-center">
                <span
                    class="text-muted me-2"
                    style="text-decoration: line-through; font-size: 14px"
                    >Rp 26.000</span
                >
                <span class="fs-5 text-dark fw-bold">Rp 40.000</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted" style="font-size: 12px"
                    >1,2RB Terjual</span
                >
                <img
                    src="{{ asset('affan/icons/dot.svg') }}"
                    alt="dot"
                    class="dot-icon"
                />
                <i
                    class="bi bi-heart"
                    style="font-size: 20px; color: var(--primary-color)"
                ></i>
            </div>
        </div>

        <!-- Product Name -->
        <div class="col mt-3">
            <span class="text-muted small">John Lewis ANYDAY</span>
            <h5 class="fw-bold">Long Sleeve Overshirt, Khaki, 6</h5>
        </div>

        <!-- Product Variants -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="d-flex align-items-center gap-1 small text-muted">
                <span>3 warna</span><span>,</span><span>2 ukuran</span>
            </div>
            <i class="bi bi-chevron-right text-dark"></i>
        </div>
        <div class="d-flex align-items-center gap-1 mt-2">
            <span
                class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2"
            >
                <img
                    class="rounded-circle"
                    style="max-width: 16px"
                    src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                    alt=""
                />
                Merah
            </span>
            <span
                class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2"
            >
                <img
                    class="rounded-circle"
                    style="max-width: 16px"
                    src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                    alt=""
                />
                Kuning
            </span>
            <span
                class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2"
            >
                <img
                    class="rounded-circle"
                    style="max-width: 16px"
                    src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                    alt=""
                />
                Hijau
            </span>
        </div>

        <!-- Product Reviews -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-dark">Ulasan Pembeli</span>
                <i class="bi bi-star-fill text-warning"></i>
                <span class="text-muted">4.5</span>
            </div>
            <a
                href="{{ route('user.buyer-reviews') }}"
                class="text-primary small fw-bold"
                >Lihat Semua</a
            >
        </div>

        <!-- Buyer Testimonials -->
        <div class="col mt-3">
            <div class="d-flex gap-1">
                <i
                    class="bi bi-star-fill text-warning"
                    style="font-size: 20px"
                ></i>
                <i
                    class="bi bi-star-fill text-warning"
                    style="font-size: 20px"
                ></i>
                <i
                    class="bi bi-star-fill text-warning"
                    style="font-size: 20px"
                ></i>
                <i
                    class="bi bi-star-fill text-warning"
                    style="font-size: 20px"
                ></i>
                <i
                    class="bi bi-star-fill text-warning"
                    style="font-size: 20px"
                ></i>
            </div>
            <div class="mt-3">
                <p>Varian: <span>Hitam - XL</span></p>
                <p>
                    I have been using ShopSnap for a while now, and I'm
                    impressed with the wide range of products available.
                </p>
            </div>
            <div class="mt-3 d-flex gap-2">
                <img
                    src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                    alt="User Product Photo"
                    class="rounded img-fluid"
                    style="max-width: 48px"
                />
                <img
                    src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                    alt="User Product Photo"
                    class="rounded img-fluid"
                    style="max-width: 48px"
                />
                <img
                    src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                    alt="User Product Photo"
                    class="rounded img-fluid"
                    style="max-width: 48px"
                />
            </div>
            <p class="mt-2 small text-muted">Shipon Hossain, 10 Mar 2024</p>
        </div>

        <!-- Product Details -->
        <div class="col mt-3">
            <span class="fw-bold text-dark">Detail Produk</span>
            <div class="row mt-2">
                <div class="col-4 small text-muted">Koleksi</div>
                <div class="col-8 small text-primary fw-bold">Fashion</div>
            </div>
        </div>

        <!-- Product Description -->
        <div class="col mt-3">
            <span class="fw-bold text-dark">Deskripsi Produk</span>
            <p id="product-description" class="small text-muted mt-1">
                Boba etiam ut bulla tea est potus dilectus singulari
                compositione saporum et textuum, quae in Taiwan annis 1980 orta
                sunt...
                <a
                    href="#"
                    id="read-more-link"
                    class="text-primary fw-bold"
                    onclick="toggleDescription(event)"
                    >Baca Selengkapnya</a
                >
            </p>
        </div>

        <!-- Shipping Info -->
        <div
            class="d-flex justify-content-between align-items-center mt-3 p-2 bg-light rounded"
        >
            <div class="d-flex align-items-center gap-2">
                <img
                    src="{{ asset('affan/icons/car_cargo.svg') }}"
                    alt="car cargo"
                    style="width: 24px"
                />
                <div>
                    <span class="d-block text-dark small fw-bold"
                        >JNT Express (Rp 0)</span
                    >
                    <span class="text-muted small">Estimasi tiba 6-9 Okt</span>
                </div>
            </div>
            <i class="bi bi-chevron-right text-dark"></i>
        </div>

        <hr class="my-4" />

        <!-- Recommended Products -->
        <div class="mt-4">
            <h5 class="fs-6">Rekomendasi Untukmu</h5>
            <div class="row g-2 mt-3">
                <?php for ($i = 1; $i <= 9; $i++) { ?>
                <div class="col-6 col-lg-3">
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

    <!-- Footer -->
    <div class="container footer-nav-area" id="footerNav" style="height: 64px">
        <div class="container">
            <div
                class="footer-nav position-relative d-flex justify-content-center align-items-center"
            >
                <div
                    class="container d-flex justify-content-between align-items-center gap-2"
                >
                    <!-- Tombol Chat -->
                    <a
                        class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                        style="width: 40px; height: 40px"
                    >
                        <img
                            src="{{ asset('affan/icons/message-square.svg') }}"
                            alt="Chat Icon"
                        />
                    </a>

                    <!-- Tombol Keranjang -->
                    <a
                        href="#"
                        data-bs-toggle="modal"
                        data-bs-target="#cartModal"
                        class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                        style="width: 40px; height: 40px"
                    >
                        <img
                            src="{{ asset('affan/icons/shopping-cart.svg') }}"
                            alt="Cart Icon"
                        />
                    </a>
                    <!-- Tombol Beli Langsung -->
                    <button
                        class="btn btn-primary flex-grow-1"
                        style="height: 40px"
                    >
                        Beli Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div
    class="modal fade-up"
    id="cartModal"
    tabindex="-1"
    aria-labelledby="bottomModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-bottom">
        <div class="modal-content rounded-top-lg">
            <!-- Header Modal -->
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="bottomModalLabel">
                    Nama Produk
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <div class="d-flex align-items-center mb-3">
                    <strong class="text-dark" style="font-size: 16px"
                        >Merah-S</strong
                    >
                    <span class="text-muted ms-auto">Rp 125.000</span>
                </div>

                <hr />

                <!-- Pilihan Warna -->
                <span class="fw-bold" style="font-size: 14px">Warna</span>
                <div class="d-flex gap-2 mt-3">
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >Merah</span
                    >
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >Biru</span
                    >
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >Kayas</span
                    >
                </div>

                <hr />

                <!-- Pilihan Ukuran -->
                <span class="fw-bold" style="font-size: 14px">Ukuran</span>
                <div class="d-flex gap-2 mt-3">
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >S</span
                    >
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >M</span
                    >
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >L</span
                    >
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >XL</span
                    >
                    <span
                        class="badge rounded-pill bg-light text-dark py-2 px-3"
                        >XXL</span
                    >
                </div>

                <hr />

                <!-- Jumlah Produk -->
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="font-size: 14px">Jumlah</span>
                    <div class="d-flex align-items-center">
                        <button
                            class="btn btn-sm btn-outline-secondary rounded-circle"
                            onclick="decrement()"
                            style="width: 32px; height: 32px"
                        >
                            -
                        </button>
                        <span class="mx-3" id="productQuantity">1</span>
                        <button
                            class="btn btn-sm btn-outline-secondary rounded-circle"
                            onclick="increment()"
                            style="width: 32px; height: 32px"
                        >
                            +
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="modal-footer border-0">
                <button class="btn btn-primary rounded-pill w-100 py-2">
                    Masukan Keranjang
                </button>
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
<script>
    let quantity = 1;

    function increment() {
        quantity++;
        document.getElementById("productQuantity").textContent = quantity;
    }

    function decrement() {
        if (quantity > 1) {
            quantity--;
            document.getElementById("productQuantity").textContent = quantity;
        }
    }

    function toggleDescription(event) {
        event.preventDefault(); // Mencegah reload halaman

        const description = document.getElementById("product-description");
        const link = document.getElementById("read-more-link");

        const fullText = `Boba etiam ut bulla tea est potus dilectus singulari compositione saporum et textuum, quae in Taiwan annis 1980 orta sunt. Boba refert ad pilas masticas tapiocas in fundo potus inventas, quae typice lacte tea nigro sapiuntur. Boba phaenomenon culturalem globalem facta est, et diversas variae saporum, colorum, et formatorum hodie invenitur...`;
        const shortText = `Boba etiam ut bulla tea est potus dilectus singulari compositione saporum et textuum, quae in Taiwan annis 1980 orta sunt...`;

        // Mengecek apakah teks saat ini adalah ringkasan atau lengkap
        if (link.textContent === "Baca Selengkapnya") {
            description.innerHTML = `${fullText} <a href="#" id="read-more-link" class="text-primary fw-bold" onclick="toggleDescription(event)">Tutup</a>`;
        } else {
            description.innerHTML = `${shortText} <a href="#" id="read-more-link" class="text-primary fw-bold" onclick="toggleDescription(event)">Baca Selengkapnya</a>`;
        }
    }
</script>
@endpush
