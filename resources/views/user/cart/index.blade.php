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

<x-user-header-main-with-back href="{{ route($lastRoute) }}" />

<div class="page-content-wrapper">
    <div class="custom-mobile-container container mb-5 bg-white pb-5 pt-3">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold" style="font-size: 18px">Keranjang</span>
        </div>

        <!-- Pilih Semua -->
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <input class="form-check-input" id="selectAll" type="checkbox" style="transform: scale(1.2)" />
                <span class="text-primary fw-bold ms-3" style="font-size: 14px; cursor: pointer"
                    onclick="document.getElementById('selectAll').click()">Pilih semua</span>
            </div>
            <i class="bi bi-trash text-dark" style="font-size: 1.2rem; cursor: pointer"></i>
        </div>

        <div class="col" style="margin-top: 32px">
            <!-- Item Produk -->
            <div class="d-flex align-items-center justify-content-start border-bottom mb-3 pb-2">
                <!-- Checkbox -->
                <input class="form-check-input product-checkbox mt-1" type="checkbox" style="transform: scale(1.3)"
                    onchange="updateTotal()" />

                <!-- Gambar Produk -->
                <img class="ms-3 rounded" src="{{ asset('affan/img/bg-img/p5.jpg') }}" alt="Product Image"
                    style="object-fit: cover; max-width: 80px; max-height: 80px" />

                <!-- Detail Produk -->
                <div class="flex-grow-1 ms-3">
                    <p class="fs-6 text-dark mb-0">Bluetooth Headphone</p>
                    <span class="text-muted" style="font-size: 14px">Size: XL</span>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="fw-bold text-dark fs-6 mb-1">Rp10.000</p>
                        <!-- Tombol Kuantitas -->
                        <div class="d-flex align-items-center gap-2">
                            <button
                                class="btn custom-btn-secondary d-flex justify-content-center align-items-center rounded-lg border p-1"
                                style="width: 30px; height: 30px" onclick="decrement(this)">
                                -
                            </button>
                            <span class="fw-bold quantity" data-price="10000">1</span>
                            <button
                                class="btn btn-primary d-flex justify-content-center align-items-center rounded-lg border p-1"
                                style="width: 30px; height: 30px" onclick="increment(this)">
                                +
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="footer-nav-area container" id="footerNav" style="height: 64px">
    <div class="container">
        <div class="footer-nav position-relative d-flex justify-content-center align-items-center">
            <div class="d-flex justify-content-between align-items-center container">
                <div class="d-flex flex-column">
                    <span class="text-muted" style="font-size: 14px">Total
                    </span>
                    <span class="fw-bold text-dark fs-6">Rp&nbsp;<span id="totalPrice">10.000</span></span>
                </div>
                <a class="btn btn-primary" href="{{ route('user.checkouts') }}">
                    Beli (<span class="text-white" id="buyButton">0</span>)
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Fungsi untuk menghitung total harga dan memperbarui button
    function updateTotal() {
        let totalPrice = 0;
        let itemCount = 0;

        // Loop melalui setiap produk yang dipilih
        document.querySelectorAll(".product-checkbox:checked").forEach((checkbox) => {
            const productContainer = checkbox.closest(".d-flex.align-items-center");

            // Mendapatkan elemen kuantitas dan harga
            const quantityElement = productContainer.querySelector(".quantity");

            if (quantityElement) {
                const price = parseInt(quantityElement.dataset.price || 0);
                const quantity = parseInt(quantityElement.textContent || 0);

                // Tambahkan harga berdasarkan kuantitas
                totalPrice += price * quantity;
                itemCount += quantity;
            }
        });

        // Update tampilan total harga dan jumlah di tombol Beli
        document.getElementById("totalPrice").textContent = totalPrice.toLocaleString("id-ID");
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
    document.getElementById('selectAll').addEventListener("change", function() {
        const isChecked = this.checked;
        const productCheckboxes = document.querySelectorAll(".product-checkbox");

        productCheckboxes.forEach((checkbox) => {
            checkbox.checked = isChecked;
        });

        updateTotal();
    });

    // Event Listener untuk checkbox produk individual
    document.querySelectorAll(".product-checkbox").forEach((checkbox) => {
        checkbox.addEventListener("change", function() {
            // Check if all product checkboxes are checked
            const allProductCheckboxes = document.querySelectorAll(".product-checkbox");
            const allChecked = Array.from(allProductCheckboxes).every(cb => cb.checked);

            // Update "Select All" checkbox
            document.getElementById('selectAll').checked = allChecked;

            updateTotal();
        });
    });

    // Tambahkan event listener untuk label "Pilih semua"
    document.querySelector('.text-primary.fw-bold').addEventListener('click', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        selectAllCheckbox.checked = !selectAllCheckbox.checked;
        selectAllCheckbox.dispatchEvent(new Event('change'));
    });
</script>
@endpush
