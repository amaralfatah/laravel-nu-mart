@extends('layouts.app')
@section('title', 'Edit Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Edit Pembelian</h3>
        </div>

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                <!-- alert -->
                <!-- / alert -->
                @if ($errors instanceof \Illuminate\Support\MessageBag && $errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $error }}
                            <button class="btn-close" data-bs-dismiss="alert" type="button" aria-label="Close"></button>
                        </div>
                    @endforeach
                @endif

                <form action="{{ route('pembelian-pemasok.update', $pembelian->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin-gudang.buying-supplies.partials.form-control')

                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <!-- / select2 -->
    <link href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css" rel="stylesheet">
    <link href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css" rel="stylesheet">

    <!-- / flatepickr -->
    <link href="{{ asset('sneat') }}/assets/vendor/libs/flatpickr/flatpickr.css" rel="stylesheet">
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <!-- / jquery repeater -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

    {{-- / Di bagian scripts --}}
    <script>
        $(document).ready(function() {
            // Inisialisasi flatpickr dengan format yang benar
            flatpickr("#tanggal_pembelian", {
                dateFormat: "Y-m-d", // Ubah format ini
                defaultDate: "{{ old('tanggal_pembelian') ?? $pembelian->tanggal_pembelian }}"
            });

            flatpickr("#tanggal_jatuh_tempo", {
                dateFormat: "Y-m-d", // Ubah format ini
                defaultDate: "{{ old('tanggal_jatuh_tempo') ?? $pembelian->tanggal_jatuh_tempo }}"
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Store current selections globally with initial values from the form
            let currentSelections = {
                supplier: $('#supplierSelect').val(), // Get initial supplier value
                products: {},
                variants: {},
                subvariants: {}
            };

            // Initialize existing items' selections
            function initializeExistingSelections() {
                $('[data-repeater-item]').each(function() {
                    const $item = $(this);
                    const repeaterId = $item.data('repeater-item');

                    currentSelections.products[repeaterId] = $item.find('.productSelect').val();
                    currentSelections.variants[repeaterId] = $item.find('.variantSelect').val();
                    currentSelections.subvariants[repeaterId] = $item.find('.subVariantSelect').val();

                    // Initialize price calculations
                    calculateTotal($item);
                });
            }

            // Modified formatRupiah to handle initial values
            function formatRupiah(number) {
                if (typeof number === 'string') {
                    number = parseInt(number.replace(/[^\d]/g, '')) || 0;
                }
                return number.toString();
            }

            function formatRupiahDisplay(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(number);
            }

            function parseRupiah(rupiahString) {
                if (typeof rupiahString === 'string') {
                    return parseInt(rupiahString.replace(/[^\d]/g, '')) || 0;
                }
                return parseInt(rupiahString) || 0;
            }

            // Modified calculateTotal to preserve existing values
            function calculateTotal($container) {
                const hargaBeli = parseInt($container.find('#hargaInput').val());
                const kuantitas = parseInt($container.find('.kuantitasInput').val()) || 1; // Default to 1
                const totalHarga = hargaBeli * kuantitas;

                $container.find('.hargaInput').val(formatRupiah(hargaBeli));
                $container.find('.totalHargaInput').val(formatRupiah(totalHarga));

                calculateGrandTotal();
            }

            function calculateGrandTotal() {
                let grandTotal = 0;
                $('.totalHargaInput').each(function() {
                    grandTotal += parseRupiah($(this).val());
                });

                $('#total_semuanya').text('Total: ' + formatRupiahDisplay(grandTotal));
                $('input[name="total_semua_harga"]').val(formatRupiah(grandTotal));
                return grandTotal;
            }

            // Modified loadSupplierProducts to maintain selections
            function loadSupplierProducts(supplierId) {
                var url = route('get-products-by-supplier', supplierId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('.productSelect').each(function() {
                            const $select = $(this);
                            const currentValue = $select.val();
                            const $container = $select.closest('[data-repeater-item]');
                            const repeaterId = $container.data('repeater-item');

                            $select.empty().append('<option disabled>Pilih Produk</option>');

                            $.each(response, function(key, product) {
                                const $option = $('<option></option>')
                                    .val(product.id)
                                    .text(product.nama);

                                if (currentValue && currentValue == product.id) {
                                    $option.prop('selected', true);
                                }

                                $select.append($option);
                            });

                            // Restore selection if it exists
                            if (currentValue) {
                                $select.val(currentValue).trigger('change');
                            }
                        });
                    }
                });
            }

            // Modified loadProductVariants to maintain selections
            function loadProductVariants(productId, $container) {
                var url = route('get-variant-by-product', productId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const $variantSelect = $container.find('.variantSelect');
                        const currentValue = $variantSelect.val();

                        $variantSelect.empty().append('<option disabled>Pilih Varian</option>');

                        $.each(response, function(key, variant) {
                            const $option = $('<option></option>')
                                .val(variant.id)
                                .text(variant.nama);

                            if (currentValue && currentValue == variant.id) {
                                $option.prop('selected', true);
                            }

                            $variantSelect.append($option);
                        });

                        // Restore selection if it exists
                        if (currentValue) {
                            $variantSelect.val(currentValue).trigger('change');
                        }
                    }
                });
            }

            // Modified loadSubVariants to maintain selections
            function loadSubVariants(variantId, $container) {
                var url = route('get-sub-variant-by-variant', variantId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const $subVariantSelect = $container.find('.subVariantSelect');
                        const currentValue = $subVariantSelect.val();

                        $subVariantSelect.empty().append('<option disabled>Pilih Sub-Varian</option>');

                        $.each(response, function(key, subVariant) {
                            const $option = $('<option></option>')
                                .val(subVariant.id)
                                .text(subVariant.nama);

                            if (currentValue && currentValue == subVariant.id) {
                                $option.prop('selected', true);
                            }

                            $subVariantSelect.append($option);
                        });

                        // Restore selection if it exists
                        if (currentValue) {
                            $subVariantSelect.val(currentValue).trigger('change');
                        }
                    }
                });
            }

            // Modified loadSubVariantPrices to maintain existing prices
            function loadSubVariantPrices(subVariantId, $container) {
                var url = route('get-prices-by-subvariant', subVariantId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const $hargaInput = $container.find('.hargaInput');
                        const currentPrice = parseRupiah($hargaInput.val());

                        // Only update price if there isn't one already set
                        if (!currentPrice) {
                            $hargaInput.val(formatRupiah(response.harga_beli));
                        }

                        calculateTotal($container);
                    }
                });
            }

            // Modified bindSelectEvents to handle edit mode
            function bindSelectEvents($container) {
                // Product select change event
                $container.find('.productSelect').change(function() {
                    const $this = $(this);
                    const selectedProduct = $this.val();
                    const $item = $this.closest('[data-repeater-item]');
                    const repeaterId = $item.data('repeater-item');

                    if (selectedProduct) {
                        currentSelections.products[repeaterId] = selectedProduct;
                        loadProductVariants(selectedProduct, $item);
                    }
                });

                // Variant select change event
                $container.find('.variantSelect').change(function() {
                    const $this = $(this);
                    const selectedVariant = $this.val();
                    const $item = $this.closest('[data-repeater-item]');
                    const repeaterId = $item.data('repeater-item');

                    if (selectedVariant) {
                        currentSelections.variants[repeaterId] = selectedVariant;
                        loadSubVariants(selectedVariant, $item);
                    }
                });

                // Sub-variant select change event
                $container.find('.subVariantSelect').change(function() {
                    const $this = $(this);
                    const selectedSubVariant = $this.val();
                    const $item = $this.closest('[data-repeater-item]');
                    const repeaterId = $item.data('repeater-item');

                    if (selectedSubVariant) {
                        currentSelections.subvariants[repeaterId] = selectedSubVariant;
                        loadSubVariantPrices(selectedSubVariant, $item);
                    }
                });

                // Quantity change event
                $container.find('.kuantitasInput').on('input', function() {
                    calculateTotal($(this).closest('[data-repeater-item]'));
                });

                // Price input event
                $container.find('.hargaInput').on('input', function() {
                    calculateTotal($(this).closest('[data-repeater-item]'));
                });
            }

            // Initialize form repeater with edit mode settings
            $('.form-repeater').repeater({
                defaultValues: {
                    'text-input': ''
                },
                repeaters: [{
                    selector: '.inner-repeater',
                    isFirstItemUndeletable: true,
                }],
                show: function() {
                    const $newItem = $(this);
                    $newItem.slideDown();

                    // Initialize Select2
                    $newItem.find('.js-example-templating').each(function() {
                        $(this).select2({
                            templateResult: formatState,
                            templateSelection: formatSelection,
                            theme: 'bootstrap-5'
                        });
                    });

                    // Load products if supplier is selected
                    if (currentSelections.supplier) {
                        loadSupplierProducts(currentSelections.supplier);
                    }

                    // Set default quantity
                    if (!$newItem.find('.kuantitasInput').val()) {
                        $newItem.find('.kuantitasInput').val(1);
                    }

                    // Bind events
                    bindSelectEvents($newItem);
                },
                hide: function(deleteElement) {
                    $(this).slideUp(deleteElement, function() {
                        $(this).remove();
                        calculateGrandTotal();
                    });
                }
            });

            // Initialize Select2
            $('.js-example-templating').select2({
                templateResult: formatState,
                templateSelection: formatSelection,
                theme: 'bootstrap-5'
            });

            // Format functions for Select2
            function formatState(state) {
                if (!state.id) return state.text;
                var imageUrl = $(state.element).data('image');
                return imageUrl ?
                    $('<span><img src="' + imageUrl + '" class="rounded product-image me-2" width="30px" /> ' +
                        state.text + '</span>') :
                    state.text;
            }

            function formatSelection(state) {
                if (!state.id) return state.text;
                var imageUrl = $(state.element).data('image');
                return imageUrl ?
                    $('<span><img src="' + imageUrl + '" class="rounded product-image me-2" width="30px" /> ' +
                        state.text + '</span>') :
                    state.text;
            }

            // Supplier change handler
            $('#supplierSelect').change(function() {
                const selectedSupplier = $(this).val();
                currentSelections.supplier = selectedSupplier;

                if (selectedSupplier) {
                    $('#productForm').removeClass('d-none');
                    loadSupplierProducts(selectedSupplier);
                } else {
                    $('#productForm').addClass('d-none');
                }
            });

            // Initialize existing selections and calculations
            initializeExistingSelections();

            // Show product form if supplier is selected
            if ($('#supplierSelect').val()) {
                $('#productForm').removeClass('d-none');
            }

            // Bind events to initial elements
            bindSelectEvents($('.form-repeater'));
        });
    </script>

    <!-- flatpickr -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script>
        $(document).ready(function() {
            flatpickr(".flatPickr");
            flatpickr("#purchase_date", {
                dateFormat: "d/m/Y", // Format tanggal menjadi dd/mm/yyyy
                onChange: function(selectedDates, dateStr) {
                    const purchaseDateDisplay = document.getElementById('purchase_date_display');
                    purchaseDateDisplay.innerText = "Purwakarta, " +
                        dateStr; // Tampilkan dateStr yang sudah diformat
                }
            });
        });
    </script>
@endpush
