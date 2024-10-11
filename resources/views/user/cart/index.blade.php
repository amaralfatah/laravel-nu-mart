@extends('user.layouts.sub-app') @section('title', 'Keranjang') @push('styles')
<style>
    /* Style untuk item produk */
    .d-flex.align-items-start.mb-3.p-2.border.rounded.shadow-sm {
        background-color: #fff;
        transition: transform 0.2s ease;
    }

    .d-flex.align-items-start.mb-3.p-2.border.rounded.shadow-sm:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* Style untuk harga */
    .fw-bold.text-danger {
        font-size: 15px;
        color: #ff4757;
    }

    /* Checkbox lebih besar dan estetis */
    .form-check-input {
        border-color: #6c757d;
        background-color: transparent;
    }

    .form-check-input:checked {
        background-color: #4caf50;
        border-color: #4caf50;
    }
</style>
@endpush @section('content')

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
                <a href="{{ route('user.carts') }}">
                    <i class="bi bi-cart text-dark ms-3"></i>
                </a>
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
    <div class="container custom-mobile-container bg-white pt-3 pb-5 mb-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold" style="font-size: 18px">Keranjang</span>
        </div>

        <!-- Pilih Semua -->
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <input
                    type="checkbox"
                    class="form-check-input"
                    style="transform: scale(1.2)"
                />
                <span
                    class="text-primary fw-bold ms-3"
                    style="font-size: 14px; cursor: pointer"
                    >Pilih semua</span
                >
            </div>
            <i
                class="bi bi-trash text-dark"
                style="font-size: 1.2rem; cursor: pointer"
            ></i>
        </div>

        <div class="col" style="margin-top: 32px">
            <!-- Item Produk -->
            <div
                class="d-flex align-items-center justify-content-start pb-2 mb-3 border-bottom"
            >
                <!-- Checkbox -->
                <input
                    type="checkbox"
                    class="form-check-input mt-1 product-checkbox"
                    style="transform: scale(1.3)"
                    onchange="updateTotal()"
                />

                <!-- Gambar Produk -->
                <img
                    src="{{ asset('affan/img/bg-img/p5.jpg') }}"
                    alt="Product Image"
                    class="rounded ms-3"
                    style="object-fit: cover; max-width: 80px; max-height: 80px"
                />

                <!-- Detail Produk -->
                <div class="flex-grow-1 ms-3">
                    <p class="mb-0 fs-6 text-dark">Bluetooth Headphone</p>
                    <span class="text-muted" style="font-size: 14px"
                        >Size: XL</span
                    >
                    <div
                        class="d-flex justify-content-between align-items-center"
                    >
                        <p class="fw-bold text-dark mb-1 fs-6">Rp10.000</p>
                        <!-- Tombol Kuantitas -->
                        <div class="d-flex align-items-center gap-2">
                            <button
                                class="btn custom-btn-secondary border rounded-lg p-1 d-flex justify-content-center align-items-center"
                                style="width: 30px; height: 30px"
                                onclick="decrement(this)"
                            >
                                -
                            </button>
                            <span class="fw-bold quantity" data-price="10000"
                                >1</span
                            >
                            <button
                                class="btn btn-primary border rounded-lg p-1 d-flex justify-content-center align-items-center"
                                style="width: 30px; height: 30px"
                                onclick="increment(this)"
                            >
                                +
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer : Total dan Tombol Beli -->
        <div
            class="container footer-nav-area"
            id="footerNav"
            style="height: 64px"
        >
            <div class="container">
                <div
                    class="footer-nav position-relative d-flex justify-content-center align-items-center"
                >
                    <div
                        class="container d-flex justify-content-between align-items-center"
                    >
                        <div class="d-flex flex-column">
                            <span class="text-muted" style="font-size: 14px"
                                >Total
                            </span>
                            <span class="fw-bold text-dark fs-6"
                                >Rp&nbsp;<span id="totalPrice"
                                    >10.000</span
                                ></span
                            >
                        </div>
                        <button class="btn btn-primary">
                            Beli (<span id="buyButton" class="text-white"
                                >0</span
                            >)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk menghitung total harga dan memperbarui button
        function updateTotal() {
            let totalPrice = 0;
            let itemCount = 0;

            // Loop melalui setiap produk yang dipilih
            document
                .querySelectorAll(".product-checkbox:checked")
                .forEach((checkbox) => {
                    const productContainer = checkbox.closest(
                        ".d-flex.align-items-center"
                    );

                    // Mendapatkan elemen kuantitas dan harga
                    const quantityElement =
                        productContainer.querySelector(".quantity");

                    if (quantityElement) {
                        const price = parseInt(
                            quantityElement.dataset.price || 0
                        ); // gunakan 0 jika data-price tidak ditemukan
                        const quantity = parseInt(
                            quantityElement.textContent || 0
                        );

                        // Tambahkan harga berdasarkan kuantitas
                        totalPrice += price * quantity;
                        itemCount += quantity;
                    }
                });

            // Update tampilan total harga dan jumlah di tombol Beli
            document.getElementById("totalPrice").textContent =
                totalPrice.toLocaleString("id-ID");
            document.getElementById("buyButton").textContent = itemCount;
        }

        function increment(button) {
            const quantityElement = button.previousElementSibling;
            let quantity = parseInt(quantityElement.textContent);
            quantity++;
            quantityElement.textContent = quantity;
            updateTotal();
        }

        function decrement(button) {
            const quantityElement = button.nextElementSibling;
            let quantity = parseInt(quantityElement.textContent);
            if (quantity > 1) {
                quantity--;
                quantityElement.textContent = quantity;
                updateTotal();
            }
        }

        // Event Listener untuk checkbox "Pilih Semua"
        document
            .querySelector(".form-check-input")
            .addEventListener("change", function () {
                const isChecked = this.checked;
                document
                    .querySelectorAll(".product-checkbox")
                    .forEach((checkbox) => {
                        checkbox.checked = isChecked;
                    });
                updateTotal();
            });

        // Event Listener untuk checkbox produk individual
        document.querySelectorAll(".product-checkbox").forEach((checkbox) => {
            checkbox.addEventListener("change", updateTotal);
        });
    </script>
</div>
