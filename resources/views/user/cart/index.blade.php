@extends('user.layouts.sub-app')

@section('title', 'Keranjang')

@push('styles')
    <style>
        /* Style untuk item produk */
        .product-item {
            background-color: #fff;
            transition: transform 0.2s ease;
        }

        .product-item:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
@endpush

@section('content')

    <x-user-header-main-with-back href="{{ isset($lastRoute['url']) ? $lastRoute['url'] : route('user.dashboard') }}" />

    <div class="page-content-wrapper">
        <div class="custom-mobile-container container mb-5 bg-white pb-5 pt-3">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Keranjang Belanja</h5>
                <span class="badge bg-primary">{{ $cart->items->count() }} Item</span>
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
                @forelse($cart->items as $item)
                    <div class="product-item d-flex align-items-center justify-content-between border-bottom mb-3 p-3"
                        style="background-color: #fff; transition: transform 0.2s ease;">
                        <!-- Checkbox -->
                        <!-- Bagian HTML Checkbox -->
                        <div class="form-check">
                            <input class="form-check-input product-checkbox" data-id="{{ $item->id }}"
                                data-product-id="{{ $item->product_id }}" data-variant-id="{{ $item->variant_id }}"
                                data-sub-variant-id="{{ $item->sub_variant_id }}" type="checkbox"
                                style="transform: scale(1.3); border-color: #6c757d; background-color: transparent;"
                                {{ $item->selected ? 'checked' : '' }} onchange="updateTotal()">
                        </div>

                        <!-- Gambar Produk -->
                        <img class="ms-3 rounded"
                            src="{{ asset('fotoproduk/' . $item->product->fotoproduk->first()->nama) }}"
                            alt="{{ $item->product->nama }}" style="object-fit: cover; width: 80px; height: 80px;">

                        <!-- Detail Produk -->
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex flex-row">
                                <div class="flex-grow-1">
                                    <p class="fs-6 text-dark mb-0" style="font-weight: 500;">{{ $item->product->nama }}</p>
                                    <span class="text-muted" style="font-size: 14px;">
                                        {{ $item->variant->nama }} - {{ $item->subVariant->nama }}
                                    </span>
                                </div>

                                <!-- Tombol Hapus -->
                                <div class="dropdown" style="line-height: 1;">
                                    <button class="btn btn-sm btn-icon" data-bs-toggle="dropdown" type="button"
                                        aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical" style="font-size: 18px;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <form action="{{ route('user.cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit">
                                                    <i class="bi bi-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <p class="text-danger mb-1" style="font-size: 16px; font-weight: 600;">
                                    {{ $item->price }}
                                </p>
                                <!-- Tombol Kuantitas -->
                                <div class="d-flex align-items-center rounded border" style="width: fit-content;">
                                    <button class="btn btn-sm pe-1 ps-2" style="line-height: 1;"
                                        onclick="updateQuantity('{{ $item->id }}', 'decrease')">
                                        <i class="bi bi-dash text-primary" style="font-size: 16px;"></i>
                                    </button>
                                    <span class="quantity px-2" data-id="{{ $item->id }}"
                                        data-price="{{ $item->price }}" style="font-size: 16px;">
                                        {{ $item->qty }}
                                    </span>
                                    <button class="btn btn-sm pe-2 ps-1" style="line-height: 1;"
                                        onclick="updateQuantity('{{ $item->id }}', 'increase')">
                                        <i class="bi bi-plus text-primary" style="font-size: 16px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="py-5 text-center">
                        <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                        <p class="mt-3">Keranjang belanja kamu masih kosong</p>
                        <a class="btn btn-primary mt-2" href="{{ route('user.dashboard') }}">
                            Mulai Belanja
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bagian Footer dengan Total dan Checkout -->
    <div class="footer-nav-area container" id="footerNav" style="height: 64px">
        <div class="container">
            <div class="footer-nav position-relative d-flex justify-content-center align-items-center">
                <div class="d-flex justify-content-between align-items-center container">
                    <div class="d-flex flex-column">
                        <span class="text-muted" style="font-size: 14px">Total</span>
                        <span class="fw-bold text-dark fs-6">
                            <span id="totalPrice">{{ $cart->items->where('selected', true)->sum('subtotal') }}</span>
                        </span>
                    </div>
                    <div>
                        @php
                            $selectedItems = $cart->items->where('selected', true);
                            if ($selectedItems->count() > 0) {
                                $queryParams = ['items' => []];
                                foreach ($selectedItems as $item) {
                                    $queryParams['items'][] = [
                                        'product' => $item->product_id,
                                        'variant' => $item->variant_id,
                                        'subVariant' => $item->sub_variant_id,
                                        'qty' => $item->qty,
                                    ];
                                }
                            }
                        @endphp

                        <a class="btn btn-primary {{ $selectedItems->count() == 0 ? 'disabled' : '' }}"
                            href="{{ route('user.checkouts', ['data' => isset($queryParams) ? json_encode($queryParams) : '']) }}">
                            Checkout ({{ $selectedItems->sum('qty') }})
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Fungsi untuk memperbarui total harga dan jumlah item yang dipilih
        function updateTotal() {
            let totalPrice = 0;
            let itemCount = 0;
            const selectedItems = [];

            document.querySelectorAll(".product-checkbox:checked").forEach((checkbox) => {
                const productContainer = checkbox.closest(".product-item");
                const quantityElement = productContainer.querySelector(".quantity");

                // Ambil data dari data attributes
                const productId = checkbox.getAttribute('data-product-id');
                const variantId = checkbox.getAttribute('data-variant-id');
                const subVariantId = checkbox.getAttribute('data-sub-variant-id');

                if (quantityElement) {
                    const price = parseFloat(quantityElement.dataset.price);
                    const quantity = parseInt(quantityElement.textContent);
                    totalPrice += price * quantity;
                    itemCount += quantity;

                    selectedItems.push({
                        product: productId,
                        variant: variantId,
                        subVariant: subVariantId,
                        qty: quantity
                    });
                }
            });

            // Update total price display
            document.getElementById("totalPrice").textContent = formatRupiah(totalPrice);

            // Update checkout button
            const checkoutBtn = document.querySelector('.btn-primary');
            if (selectedItems.length > 0) {
                checkoutBtn.classList.remove('disabled');
                const queryParams = {
                    items: selectedItems
                };
                checkoutBtn.href = `{{ route('user.checkouts') }}?data=${encodeURIComponent(JSON.stringify(queryParams))}`;
            } else {
                checkoutBtn.classList.add('disabled');
                checkoutBtn.href = '#';
            }

            // Debug log
            console.log('Selected Items:', selectedItems);
        }

        // Fungsi untuk memformat angka menjadi format rupiah
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(number).replace('IDR', 'Rp');
        }

        function updateQuantity(itemId, action) {
            const quantityElement = document.querySelector(`.quantity[data-id="${itemId}"]`);
            let quantity = parseInt(quantityElement.textContent);

            if (action === 'increase') {
                quantity++;
            } else if (action === 'decrease' && quantity > 1) {
                quantity--;
            }

            quantityElement.textContent = quantity;
            updateTotal();
        }

        // Event listener untuk checkbox "Pilih Semua"
        document.getElementById('selectAll').addEventListener("change", function() {
            const isChecked = this.checked;
            document.querySelectorAll(".product-checkbox").forEach((checkbox) => {
                checkbox.checked = isChecked;
            });
            updateTotal();
        });

        // Event listener untuk checkbox individual
        document.querySelectorAll(".product-checkbox").forEach((checkbox) => {
            checkbox.addEventListener("change", function() {
                const allChecked = Array.from(document.querySelectorAll(".product-checkbox"))
                    .every(cb => cb.checked);
                document.getElementById('selectAll').checked = allChecked;
                updateTotal();
            });
        });

        // Initial update
        updateTotal();
    </script>
@endpush
