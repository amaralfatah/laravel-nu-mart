@extends('user.layouts.sub-app') @section('title', 'Detail Produk')
@push('styles')
    <style>
        .selected {
            color: white !important;
            background-color: var(--primary-color) !important;
            /* Ganti dengan gaya pilihan yang Anda inginkan */
        }
    </style>
@endpush
@push('head-scripts')
@endpush

@section('content')

    <x-user-header-main-with-back action="#" backRoute="{{ route('user.dashboard') }}" />

    <div class="page-content-wrapper">
        <div class="container bg-white py-1 pb-5">
            <!-- Product Carousel -->
            <div class="col mt-2">
                <x-user-product-carousel :images="['affan/img/bg-img/p1.jpg', 'affan/img/bg-img/p2.jpg', 'affan/img/bg-img/p3.jpg']" />
            </div>

            <!-- Product Price and Sold Count -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="d-flex align-items-center">
                    <span class="text-muted me-2" style="text-decoration: line-through; font-size: 14px">Rp 26.000</span>
                    <span class="fs-5 text-dark fw-bold">Rp 40.000</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted" style="font-size: 12px">1,2RB Terjual</span>
                    <img src="{{ asset('affan/icons/dot.svg') }}" alt="dot" class="dot-icon" />
                    <i class="bi bi-heart" style="font-size: 20px; color: var(--primary-color)"></i>
                </div>
            </div>

            <!-- Product Name -->
            <div class="col mt-3">
                <span class="text-muted small">John Lewis ANYDAY</span>
                <h5 class="fw-bold">Long Sleeve Overshirt, Khaki, 6</h5>
            </div>

            <!-- Product Variants -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#variantModal"
                class="d-flex justify-content-between align-items-center mt-3">
                <div class="d-flex align-items-center gap-1 small text-muted">
                    <span>3 warna</span><span>,</span><span>2 ukuran</span>
                </div>
                <i class="bi bi-chevron-right text-dark"></i>
            </a>

            <div class="d-flex align-items-center gap-1 mt-2">
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    Merah
                </span>
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    Kuning
                </span>
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    Hijau
                </span>
            </div>
            <div class="d-flex align-items-center gap-1 mt-2">
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    XS
                </span>
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    S
                </span>
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    M
                </span>
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    L
                </span>
                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                    <img class="rounded-circle" style="max-width: 16px" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="" />
                    XL
                </span>
            </div>

            <!-- Product Reviews -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-dark">Ulasan Pembeli</span>
                    <i class="bi bi-star-fill text-warning"></i>
                    <span class="text-muted">4.5</span>
                </div>
                <a href="{{ route('user.buyer-reviews') }}" class="text-primary small fw-bold">Lihat Semua</a>
            </div>

            <!-- Buyer Testimonials -->
            <div class="col mt-3">
                <div class="d-flex gap-1">
                    <i class="bi bi-star-fill text-warning" style="font-size: 20px"></i>
                    <i class="bi bi-star-fill text-warning" style="font-size: 20px"></i>
                    <i class="bi bi-star-fill text-warning" style="font-size: 20px"></i>
                    <i class="bi bi-star-fill text-warning" style="font-size: 20px"></i>
                    <i class="bi bi-star-fill text-warning" style="font-size: 20px"></i>
                </div>
                <div class="mt-3">
                    <p>Varian: <span>Hitam - XL</span></p>
                    <p>
                        I have been using ShopSnap for a while now, and I'm
                        impressed with the wide range of products available.
                    </p>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <img src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="User Product Photo" class="rounded img-fluid"
                        style="max-width: 48px" />
                    <img src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="User Product Photo" class="rounded img-fluid"
                        style="max-width: 48px" />
                    <img src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="User Product Photo" class="rounded img-fluid"
                        style="max-width: 48px" />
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
                    <a href="#" id="read-more-link" class="text-primary fw-bold"
                        onclick="toggleDescription(event)">Baca
                        Selengkapnya</a>
                </p>
            </div>

            <!-- Shipping Info -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#shippingCostModal"
                class="d-flex justify-content-between align-items-center mt-3 p-2 bg-light rounded">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('affan/icons/car_cargo.svg') }}" alt="car cargo" style="width: 24px" />
                    <div>
                        <span class="d-block text-dark small fw-bold">JNT Express (Rp 0)</span>
                        <span class="text-muted small">Estimasi tiba 6-9 Okt</span>
                    </div>
                </div>
                <i class="bi bi-chevron-right text-dark"></i>
            </a>

            <hr class="my-4" />

            <!-- Recommended Products -->
            <div class="mt-4">
                <h5 class="fs-6">Rekomendasi Untukmu</h5>
                <div class="row g-2 mt-3">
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

        <!-- Footer -->
        <div class="container footer-nav-area" id="footerNav" style="height: 64px">
            <div class="container">
                <div class="footer-nav position-relative d-flex justify-content-center align-items-center">
                    <div class="container d-flex justify-content-between align-items-center gap-2">
                        <!-- Tombol Chat -->
                        <a class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                            style="width: 40px; height: 40px">
                            <img src="{{ asset('affan/icons/message-square.svg') }}" alt="Chat Icon" />
                        </a>

                        <!-- Tombol Keranjang -->
                        <a href="#" data-bs-toggle="modal" data-bs-target="#cartModal"
                            class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                            style="width: 40px; height: 40px">
                            <img src="{{ asset('affan/icons/shopping-cart.svg') }}" alt="Cart Icon" />
                        </a>
                        <!-- Tombol Beli Langsung -->
                        <a href="#" data-bs-toggle="modal" data-bs-target="#checkoutModal"
                            class="btn btn-primary flex-grow-1 h-100">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->

    <!-- Modal Checkout -->
    <x-user-modal-bottom title="Nama Produk" id="checkoutModal">
        <form action="{{ route('user.checkouts') }}">
            <div class="d-flex align-items-center mb-3">
                <strong class="text-dark" style="font-size: 16px">Merah-S</strong>
                <span class="text-muted ms-auto">Rp 125.000</span>
            </div>

            <hr />

            <!-- Pilihan Warna -->
            @for ($i = 0; $i <= 1; $i++)
                <span class="fw-bold" style="font-size: 14px">Variants {{ $i }}</span>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @for ($y = 0; $y <= 2; $y++)
                        <span class="badge rounded-pill bg-light text-dark py-2 px-3"
                            data-value="subVariantCheckout{{ $y }}">subV-{{ $y }}</span>
                    @endfor
                </div>
                <input type="hidden" name="selectedVariantCheckout{{ $i }}"
                    id="selectedVariantCheckout{{ $i }}">

                <hr />
            @endfor

            <!-- Jumlah Produk -->
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size: 14px">Jumlah</span>
                <div class="d-flex align-items-center">
                    <a href="#"
                        class="btn custom-btn-secondary border rounded-lg p-1 d-flex justify-content-center align-items-center"
                        onclick="decrement(event, 'checkout')" style="width: 32px; height: 32px">
                        -
                    </a>
                    <span class="mx-3" id="productQuantityCheckout">1</span>
                    <a href="#"
                        class="btn btn-primary border rounded-lg p-1 d-flex justify-content-center align-items-center"
                        onclick="increment(event, 'checkout')" style="width: 32px; height: 32px">
                        +
                    </a>
                </div>
                <input type="hidden" name="quantity" id="quantityInputCheckout" value="1">
            </div>

            <hr />

            <button type="submit" class="btn btn-primary rounded-lg w-100 py-2 mt-3" onclick="submitForm('checkout')">
                Beli Sekarang
            </button>

        </form>
    </x-user-modal-bottom>

    <!-- Modal Cart -->
    <x-user-modal-bottom title="Keranjang" id="cartModal">
        <form action="#">
            <div class="d-flex align-items-center mb-3">
                <strong class="text-dark" style="font-size: 16px">Keranjang Anda</strong>
                <span class="text-muted ms-auto">Total: Rp 250.000</span>
            </div>

            <hr />

            <!-- Pilihan Warna -->
            @for ($i = 0; $i <= 1; $i++)
                <span class="fw-bold" style="font-size: 14px">Variants {{ $i }}</span>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @for ($y = 0; $y <= 2; $y++)
                        <span class="badge rounded-pill bg-light text-dark py-2 px-3"
                            data-value="subVariantCart{{ $y }}">subV-{{ $y }}</span>
                    @endfor
                </div>
                <input type="hidden" name="selectedVariantCart{{ $i }}"
                    id="selectedVariantCart{{ $i }}">

                <hr />
            @endfor

            <!-- Jumlah Produk -->
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size: 14px">Jumlah</span>
                <div class="d-flex align-items-center">
                    <a href="#"
                        class="btn custom-btn-secondary border rounded-lg p-1 d-flex justify-content-center align-items-center"
                        onclick="decrement(event, 'cart')" style="width: 32px; height: 32px">
                        -
                    </a>
                    <span class="mx-3" id="productQuantityCart">1</span>
                    <a href="#"
                        class="btn btn-primary border rounded-lg p-1 d-flex justify-content-center align-items-center"
                        onclick="increment(event, 'cart')" style="width: 32px; height: 32px">
                        +
                    </a>
                </div>
                <input type="hidden" name="quantity" id="quantityInputCart" value="1">
            </div>

            <hr />

            <button type="button" class="btn btn-primary rounded-lg w-100 py-2 mt-3" onclick="submitForm('cart')">
                Tambah ke Keranjang
            </button>

        </form>
    </x-user-modal-bottom>

    <!-- Modal Variant -->
    <x-user-modal-bottom title="Pilih Variants" id="variantModal">
        <div class="d-flex align-items-center mb-3">
            <strong class="text-dark" style="font-size: 16px">Pilih Variants</strong>
        </div>

        <hr />

        <!-- Pilihan Warna -->
        @for ($i = 0; $i <= 1; $i++)
            <span class="fw-bold" style="font-size: 14px">Variants {{ $i }}</span>
            <div class="d-flex gap-2 mt-3 flex-wrap">
                @for ($y = 0; $y <= 2; $y++)
                    <span class="badge rounded-pill bg-light text-dark py-2 px-3"
                        data-value="subVariant{{ $y }}">subV-{{ $y }}</span>
                @endfor
            </div>
            <input type="hidden" name="selectedVariant{{ $i }}" id="selectedVariant{{ $i }}">

            <hr />
        @endfor
    </x-user-modal-bottom>

    <x-user-modal-bottom title="Informasi Ongkir" id="shippingCostModal">
        <div class="d-flex flex-column gap-3">
            <span class="fs-6 fw-bold border-bottom p-3">Kota Bandung - Rumah Ahmad</span>

            <div class="d-flex justify-content-between">
                <span class="fs-14px">Anda belum mengatur alamat</span>
                <a href="#" class="fs-14px">Atur Sekarang</a>
            </div>

            <div class="d-flex flex-column border-bottom p-3">
                <span class="fw-bold">SiCepat Gokil (Rp 65.000)</span>
                <span class="text-muted">Estimasi tiba 12-14 Okt</span>
            </div>
            <div class="d-flex flex-column border-bottom p-3">
                <span class="fw-bold">SiCepat Gokil (Rp 65.000)</span>
                <span class="text-muted">Estimasi tiba 12-14 Okt</span>
            </div>
            <div class="d-flex flex-column border-bottom p-3">
                <span class="fw-bold">SiCepat Gokil (Rp 65.000)</span>
                <span class="text-muted">Estimasi tiba 12-14 Okt</span>
            </div>

        </div>
    </x-user-modal-bottom>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>
    {{-- descripton --}}
    <script>
        function toggleDescription(event) {
            event.preventDefault(); // Mencegah reload halaman

            const description = document.getElementById("product-description");
            const link = document.getElementById("read-more-link");

            const fullText =
                `Boba etiam ut bulla tea est potus dilectus singulari compositione saporum et textuum, quae in Taiwan annis 1980 orta sunt. Boba refert ad pilas masticas tapiocas in fundo potus inventas, quae typice lacte tea nigro sapiuntur. Boba phaenomenon culturalem globalem facta est, et diversas variae saporum, colorum, et formatorum hodie invenitur...`;
            const shortText =
                `Boba etiam ut bulla tea est potus dilectus singulari compositione saporum et textuum, quae in Taiwan annis 1980 orta sunt...`;

            // Mengecek apakah teks saat ini adalah ringkasan atau lengkap
            if (link.textContent === "Baca Selengkapnya") {
                description.innerHTML =
                    `${fullText} <a href="#" id="read-more-link" class="text-primary fw-bold" onclick="toggleDescription(event)">Tutup</a>`;
            } else {
                description.innerHTML =
                    `${shortText} <a href="#" id="read-more-link" class="text-primary fw-bold" onclick="toggleDescription(event)">Baca Selengkapnya</a>`;
            }
        }
    </script>

    <script>
        // Fungsi umum untuk menangani badge
        function setupBadgeSelection(modalId) {
            const badges = document.querySelectorAll(`#${modalId} .badge`);

            badges.forEach(badge => {
                badge.addEventListener('click', function() {
                    const variantIndex = [...badge.parentNode.children].indexOf(badge);
                    const selectedVariantInput = document.getElementById(
                        `selectedVariant${modalId === 'checkoutModal' ? 'Checkout' : modalId === 'cartModal' ? 'Cart' : ''}${Math.floor(variantIndex / 3)}`
                    );
                    const value = this.getAttribute('data-value');
                    selectedVariantInput.value = value;

                    const badgesInGroup = badge.parentNode.children;
                    for (let b of badgesInGroup) {
                        b.classList.remove('selected');
                    }
                    this.classList.add('selected'); // Menambahkan tanda ke badge yang dipilih
                });
            });
        }

        // Setup badge selection untuk semua modal
        setupBadgeSelection('checkoutModal');
        setupBadgeSelection('cartModal');
        setupBadgeSelection('variantModal');

        let quantityCheckout = 1;
        let quantityCart = 1;

        function increment(event, modal) {
            event.preventDefault();
            if (modal === 'checkout') {
                quantityCheckout++;
                updateDisplay('checkout');
            } else if (modal === 'cart') {
                quantityCart++;
                updateDisplay('cart');
            }
        }

        function decrement(event, modal) {
            event.preventDefault();
            if (modal === 'checkout' && quantityCheckout > 1) {
                quantityCheckout--;
                updateDisplay('checkout');
            } else if (modal === 'cart' && quantityCart > 1) {
                quantityCart--;
                updateDisplay('cart');
            }
        }

        function updateDisplay(modal) {
            if (modal === 'checkout') {
                document.getElementById("productQuantityCheckout").textContent = quantityCheckout;
                document.getElementById("quantityInputCheckout").value = quantityCheckout;
            } else if (modal === 'cart') {
                document.getElementById("productQuantityCart").textContent = quantityCart;
                document.getElementById("quantityInputCart").value = quantityCart;
            }
        }

        function submitForm(modal) {
            console.log(`Mengirimkan quantity untuk ${modal}: ` + (modal === 'checkout' ? quantityCheckout : quantityCart));
            // Untuk submit form jika menggunakan form action:
            document.querySelector(`#${modal} form`).submit(); // Mengirimkan formulir yang sesuai
        }
    </script>
@endpush
