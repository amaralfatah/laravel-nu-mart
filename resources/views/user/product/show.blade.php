@extends('user.layouts.sub-app') @section('title', 'Detail Produk')
@push('styles')
@endpush
@push('head-scripts')
@endpush

@section('content')

    <x-user-header-main-with-back href="{{ route('user.dashboard') }}" action="#" />
    @foreach ($data as $dataItem)
        @php
            $subVariasi = $dataItem->variasi->flatMap(function ($variasi) {
                return $variasi->subVariasi;
            });
            $minHarga = $subVariasi->min('harga_jual');
            $maxHarga = $subVariasi->max('harga_jual');
        @endphp

        <div class="page-content-wrapper">
            <div class="d-flex flex-column container gap-3 bg-white py-1 pb-5">
                <!-- Product Carousel -->
                <div class="product-carousel">
                    @foreach ($dataItem->fotoProduk as $fotoProdukItem)
                        <x-user-product-carousel :images="[asset('fotoproduk/' . $fotoProdukItem->nama)]" />
                    @endforeach
                </div>

                <!-- Product Price and Sold Count -->
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        @php
                            $subVariasi = $dataItem->variasi->flatMap(function ($variasi) {
                                return $variasi->subVariasi;
                            });

                            $minHarga = $subVariasi->min('harga_jual');
                            $maxHarga = $subVariasi->max('harga_jual');
                        @endphp
                        <span class="text-muted me-2"
                            style="text-decoration: line-through; font-size: 14px">{{ (new \App\Services\PublicService())->formatRupiah($maxHarga) }}</span>
                        <span
                            class="fs-5 text-dark fw-bold">{{ (new \App\Services\PublicService())->formatRupiah($minHarga) . ' - ' . (new \App\Services\PublicService())->formatRupiah($maxHarga) }}</span>
                    </div>
                    {{-- <div class="d-flex align-items-center gap-2">
                        <span class="text-muted" style="font-size: 12px">1,2RB Terjual</span>
                        <img src="{{ asset('affan/icons/dot.svg') }}" alt="dot" class="dot-icon" />
                        <i class="bi bi-heart" style="font-size: 20px; color: var(--primary-color)"></i>
                    </div> --}}
                </div>

                <!-- Product Name -->
                <div class="row">
                    <span class="text-primary small">{{ $dataItem->koleksi->nama }}</span>
                    <span class="fs-3 fw-bold">{{ $dataItem->nama }}</span>
                </div>

                <!-- Product Variants Section -->
                <div class="product-variants">
                    <!-- Variant Summary -->
                    <a class="variant-summary d-flex justify-content-between align-items-center mb-3" data-bs-toggle="modal"
                        data-bs-target="#productModal" href="#">
                        <div class="d-flex align-items-center small text-muted gap-1">
                            <span>{{ $dataItem->variasi->count() }} Variasi</span>
                            <span>,</span>
                            <span>{{ $dataItem->variasi->first()->subVariasi->count() }} Sub-Variasi</span>
                        </div>
                        <i class="bi bi-chevron-right text-dark"></i>
                    </a>

                    <!-- Main Variants -->
                    <div class="main-variants d-flex align-items-center mb-2 flex-wrap gap-2">
                        @foreach ($dataItem->variasi as $variasiItem)
                            <a data-bs-toggle="modal" data-bs-target="#productModal" href="#">
                                <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                                    <img class="rounded-circle" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                                        alt="Variant Image" width="16">
                                    <span>{{ $variasiItem->nama }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <!-- Sub Variants -->
                    <div class="sub-variants d-flex align-items-center flex-wrap gap-2">
                        @foreach ($variasiItem->subVariasi as $subVariasiItem)
                            <span class="badge rounded-pill bg-light text-primary d-flex align-items-center gap-2 p-2">
                                <img class="rounded-circle" src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                                    alt="Sub Variant Image" width="16">
                                <span>{{ $subVariasiItem->nama }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>

                @include('user.product.partials.product-review')

                <!-- Product Details -->
                <div class="col">
                    <span class="fw-bold text-dark">Detail Produk</span>
                    <div class="row mt-2">
                        <div class="col-4 small text-muted">Koleksi</div>
                        <div class="col-8 small text-primary fw-bold">{{ $dataItem->koleksi->nama }}</div>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="col">
                    <span class="fw-bold text-dark">Deskripsi Produk</span>
                    <p class="small text-muted mt-1" id="product-description">
                        {!! $dataItem->deskripsi !!}
                    </p>
                </div>

                <!-- Shipping Info -->
                <a class="d-flex justify-content-between align-items-center bg-light rounded p-2" data-bs-toggle="modal"
                    data-bs-target="#shippingCostModal" href="#">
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
                <div>
                    <h5 class="fs-6">Rekomendasi Untukmu</h5>
                    <div class="row g-2 mt-3">
                        @php
                            $koleksi = \App\Models\Admingudang\KoleksiModel::showDataBySlug($dataItem->koleksi->slug);
                        @endphp
                        @foreach ($koleksi as $koleksiItem)
                            @foreach ($koleksiItem->product as $productsItem)
                                <div class="col-6 col-sm-6 col-lg-3">
                                    <x-user-product-card id="{{ $productsItem->id }}" title="{{ $productsItem->nama }}"
                                        salePrice="{{ $productsItem->variasi[0]->subVariasi[0]->harga_jual }}"
                                        originalPrice="{{ 0 }}" rating="{{ rand(45, 50) / 10 }}"
                                        ratingCount="{{ rand(50, 200) }}"
                                        imageUrl="{{ asset('fotoproduk/' . $productsItem->fotoproduk[0]->nama) }}"
                                        link="{{ route('user.products.show', $productsItem->slug) }}" :isFavorite="true" />
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        @include('user.product.partials.product-footer')

        <!-- Modal -->

        <!-- Modal Product -->
        <x-user-modal-bottom id="productModal" title="{{ $dataItem->nama }}">
            <form class="needs-validation" id="productForm" action="{{ route('user.checkouts') }}" novalidate>
                <!-- Selected Variant & Price Display -->
                <div class="d-flex justify-content-between border-bottom mb-4 pb-3">
                    <div class="text-dark" id="selectedVariantText">-</div>
                    <div class="text-primary fw-bold fs-4">Rp 0</div>
                </div>

                <!-- Main Variants (Warna) -->
                <div class="border-bottom mb-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="fw-bold text-dark" style="font-size: 14px">Pilih Variasi</div>
                        <div class="text-muted"></div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($dataItem->variasi as $variasiItem)
                            <div class="variant-option">
                                <input class="btn-check main-variant" id="variasi_{{ $variasiItem->id }}"
                                    name="main_variant" data-name="{{ $variasiItem->nama }}" type="radio"
                                    value="{{ $variasiItem->id }}" required>
                                <label class="btn btn-light" for="variasi_{{ $variasiItem->id }}">
                                    <span>{{ $variasiItem->nama }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div class="invalid-feedback">
                        Pilih warna terlebih dahulu
                    </div>
                </div>

                <!-- Sub Variants (Size) untuk setiap warna -->
                @foreach ($dataItem->variasi as $variasiItem)
                    <div class="sub-variant-section border-bottom mb-4 pb-3" id="sub_variant_{{ $variasiItem->id }}"
                        style="display: none;">
                        {{-- <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="fw-bold text-dark" style="font-size: 14px">Pilih Variasi untuk
                                {{ $variasiItem->nama }}</div>
                            <div class="text-muted"></div>
                        </div> --}}

                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($variasiItem->subVariasi as $subVariasiItem)
                                <div class="variant-option">
                                    <input class="btn-check sub-variant"
                                        id="sub_variasi_{{ $variasiItem->id }}_{{ $subVariasiItem->id }}"
                                        id_sub_variasi="{{ $subVariasiItem->id }}"
                                        name="sub_variant_{{ $variasiItem->id }}"
                                        data-main-variant="{{ $variasiItem->nama }}"
                                        data-name="{{ $subVariasiItem->nama }}"
                                        data-price="{{ $subVariasiItem->harga_jual }}" type="radio"
                                        value="{{ $subVariasiItem->id }}" required disabled>
                                    <label class="btn btn-light"
                                        for="sub_variasi_{{ $variasiItem->id }}_{{ $subVariasiItem->id }}">
                                        {{ $subVariasiItem->nama }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <div class="invalid-feedback">
                            Pilih ukuran terlebih dahulu
                        </div>
                    </div>
                @endforeach

                <!-- Jumlah Produk -->
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="font-size: 14px">Jumlah</span>
                    <div class="d-flex align-items-center">
                        <a class="btn custom-btn-secondary d-flex justify-content-center align-items-center rounded-lg border p-1"
                            href="#" style="width: 32px; height: 32px" onclick="updateQuantity('decrease')">
                            -
                        </a>
                        <span class="mx-3" id="quantityDisplay">1</span>
                        <a class="btn btn-primary d-flex justify-content-center align-items-center rounded-lg border p-1"
                            href="#" style="width: 32px; height: 32px" onclick="updateQuantity('increase')">
                            +
                        </a>
                    </div>
                    <input id="quantityInput" name="quantity" type="hidden" value="1">
                </div>

                <!-- Action Buttons -->
                <div class="row g-2 d-none mt-4" id="dataTombol">
                    <div class="col-6">
                        <button class="btn btn-outline-primary w-100" type="button" onclick="handleSubmit('cart')">
                            + Keranjang
                        </button>
                    </div>
                    <div class="col-6">
                        <a class="btn btn-primary w-100" href="#" onclick="handleSubmit('checkout')">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            </form>
        </x-user-modal-bottom>

        <!-- Modal Shipping Cost -->
        <x-user-modal-bottom id="shippingCostModal" title="Informasi Ongkir">
            <div class="d-flex flex-column gap-3">
                <span class="fs-6 fw-bold border-bottom p-3">Kota Bandung - Rumah Ahmad</span>

                <div class="d-flex justify-content-between">
                    <span class="fs-14px">Anda belum mengatur alamat</span>
                    <a class="fs-14px" href="#">Atur Sekarang</a>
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

        <input id="productId" type="hidden" value="{{ $dataItem->id }}">
    @endforeach
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('productForm');
            const modalSelectedPrice = document.querySelector('.text-primary.fw-bold.fs-4');
            const variantText = document.getElementById('selectedVariantText');
            const mainPriceStrike = document.querySelector('.text-muted.me-2');
            const mainPriceRange = document.querySelector('.fs-5.text-dark.fw-bold');
            const quantityInput = document.getElementById('quantityInput');
            const quantityDisplay = document.getElementById('quantityDisplay');
            const mainVariants = document.querySelectorAll('.main-variant');
            const subVariantSections = document.querySelectorAll('.sub-variant-section');
            const subVariants = document.querySelectorAll('.sub-variant');
            const dataTombol = document.getElementById('dataTombol');

            // Initialize selectedData with product ID from form
            let selectedData = {
                productId: form.dataset.id, // Get product ID from form data attribute
                variantId: null,
                subVariantId: null,
                quantity: 1
            };

            console.log('Initial Product ID:', selectedData.productId); // Debug log

            let selectedMainVariant = null;
            let selectedSubVariant = null;
            let currentPrice = 0;

            // Format price in Rupiah
            function formatRupiah(price) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(price);
            }

            // Update selected variant text and button visibility
            function updateSelectedVariantText() {
                if (selectedMainVariant && selectedSubVariant) {
                    dataTombol.classList.remove('d-none');
                    variantText.textContent = `${selectedMainVariant} - ${selectedSubVariant}`;
                } else if (selectedMainVariant) {
                    dataTombol.classList.add('d-none');
                    variantText.textContent = `${selectedMainVariant}`;
                } else {
                    dataTombol.classList.add('d-none');
                    variantText.textContent = '-';
                }
            }

            // Update price display
            function updateDisplay() {
                const totalPrice = currentPrice * selectedData.quantity;
                modalSelectedPrice.textContent = formatRupiah(totalPrice);
            }

            // Handle main variant selection
            mainVariants.forEach(input => {
                input.addEventListener('change', function() {
                    const variantId = this.value;
                    selectedData.variantId = variantId;
                    selectedMainVariant = this.dataset.name;

                    // Log selection with product ID
                    // console.log('Selected Variant:', {
                    //     productId: document.getElementById('productId').value,
                    //     variantId: selectedData.variantId,
                    //     mainVariantName: selectedMainVariant
                    // });

                    // Reset sub-variants
                    subVariantSections.forEach(section => {
                        section.style.display = 'none';
                    });

                    // Show relevant sub-variants
                    const subVariantSection = document.getElementById(`sub_variant_${variantId}`);
                    if (subVariantSection) {
                        subVariantSection.style.display = 'block';
                    }

                    // Update prices for the selected variant
                    let minPrice = Infinity;
                    let maxPrice = 0;
                    subVariants.forEach(subVariant => {
                        if (subVariant.name === `sub_variant_${variantId}`) {
                            subVariant.disabled = false;
                            const price = parseFloat(subVariant.dataset.price);
                            minPrice = Math.min(minPrice, price);
                            maxPrice = Math.max(maxPrice, price);
                        } else {
                            subVariant.disabled = true;
                            subVariant.checked = false;
                        }
                    });

                    if (minPrice !== Infinity && maxPrice !== 0) {
                        mainPriceStrike.textContent = formatRupiah(maxPrice);
                        mainPriceRange.textContent =
                            `${formatRupiah(minPrice)} - ${formatRupiah(maxPrice)}`;
                    }

                    selectedSubVariant = null;
                    updateSelectedVariantText();
                });
            });

            // Handle sub-variant selection
            subVariants.forEach(input => {
                input.addEventListener('change', function() {
                    selectedData.subVariantId = this.getAttribute('id_sub_variasi');
                    selectedSubVariant = this.dataset.name;
                    currentPrice = parseFloat(this.dataset.price);

                    // Log the selected subvariant ID
                    id_subvarian = this.getAttribute('id_sub_variasi');
                    // Log complete selection
                    // console.log('Complete Selection:', {
                    //     productId: document.getElementById('productId').value,
                    //     variantId: selectedData.variantId,
                    //     subVariantId: selectedData.subVariantId,
                    //     quantity: selectedData.quantity,
                    //     price: currentPrice
                    // });

                    // Update displays
                    updateSelectedVariantText();
                    updateDisplay();

                    // Update main price display
                    mainPriceStrike.textContent = formatRupiah(currentPrice * 1.2);
                    mainPriceRange.textContent = formatRupiah(currentPrice);
                });
            });

            // Handle quantity updates
            window.updateQuantity = function(action) {
                let quantity = parseInt(quantityInput.value);
                if (action === 'increase' && quantity < 99) {
                    quantity++;
                } else if (action === 'decrease' && quantity > 1) {
                    quantity--;
                }
                selectedData.quantity = quantity;
                quantityInput.value = quantity;
                quantityDisplay.textContent = quantity;
                updateDisplay();

                // Log quantity update
                // console.log('Updated Quantity:', {
                //     productId: selectedData.productId,
                //     variantId: selectedData.variantId,
                //     subVariantId: selectedData.subVariantId,
                //     quantity: selectedData.quantity,
                //     currentPrice: currentPrice
                // });
            }

            // Update bagian handleSubmit di dalam script
            window.handleSubmit = function(type) {
                event.preventDefault();
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    return;
                }

                if (type === 'cart') {
                    // Create form data for cart submission
                    const formData = new FormData();
                    formData.append('product_id', document.getElementById('productId').value);
                    formData.append('variant_id', selectedData.variantId);
                    formData.append('sub_variant_id', selectedData.subVariantId);
                    formData.append('qty', selectedData.quantity);
                    formData.append('_token', '{{ csrf_token() }}');

                    // Submit to cart endpoint
                    fetch('{{ route('user.cart.add') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            throw new Error('Failed to add to cart');
                        }
                    }).catch(error => {
                        console.error('Error:', error);
                        alert('Gagal menambahkan ke keranjang');
                    });
                } else if (type === 'checkout') {
                    // Format data sesuai dengan format cart
                    const checkoutData = {
                        items: [{
                            product: document.getElementById('productId').value,
                            variant: selectedData.variantId,
                            subVariant: selectedData.subVariantId,
                            qty: selectedData.quantity
                        }]
                    };

                    // Encode data untuk URL
                    const encodedData = encodeURIComponent(JSON.stringify(checkoutData));

                    // Redirect ke halaman checkout dengan format data yang sama seperti cart
                    window.location.href = `{{ route('user.checkouts') }}?data=${encodedData}`;
                }
            }
        });
    </script>
@endpush
