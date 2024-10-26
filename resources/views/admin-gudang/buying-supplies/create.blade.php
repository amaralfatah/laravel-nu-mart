@extends('layouts.app')
@section('title', 'Tambah Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Tambah Pembelian</h3>
        </div>

        <!-- / alert -->
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                @component('components.alert', ['type' => 'danger', 'message' => $error])
                @endcomponent
            @endforeach
        @endif

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                <form action="{{ route('pembelian-pemasok.store') }}" method="POST">
                    @csrf
                    @include('admin-gudang.buying-supplies.partials.form-control')
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">

    <!-- / flatepickr -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/flatpickr/flatpickr.css">

    <!-- / quill -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/typography.css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/editor.css" />

    {{-- / Dropzone --}}
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.css" />
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <!-- / jquery repeater -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script>
        $(document).ready(function() {
            // Store current selections globally
            let currentSelections = {
                supplier: null,
                products: {},
                variants: {},
                subvariants: {}
            };

            // Function to format number to Rupiah - Modified to remove spaces and currency symbol
            function formatRupiah(number) {
                // Convert to number if it's a string
                if (typeof number === 'string') {
                    number = parseInt(number.replace(/[^\d]/g, '')) || 0;
                }
                // Return just the number without currency formatting
                return number.toString();
            }

            // Function to format number to Rupiah for display
            function formatRupiahDisplay(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(number);
            }

            // Function to parse Rupiah string back to number
            function parseRupiah(rupiahString) {
                if (typeof rupiahString === 'string') {
                    // Remove all non-digit characters including spaces and currency symbols
                    return parseInt(rupiahString.replace(/[^\d]/g, '')) || 0;
                }
                return rupiahString || 0;
            }

            // Function to calculate total price - Modified to use clean number values
            function calculateTotal($container) {
                const hargaBeli = parseRupiah($container.find('.hargaInput').val());
                const kuantitas = parseInt($container.find('.kuantitasInput').val()) || 0;
                const totalHarga = hargaBeli * kuantitas;

                $container.find('.hargaInput').val(formatRupiah(hargaBeli));
                $container.find('.totalHargaInput').val(formatRupiah(totalHarga));

                calculateGrandTotal();

            }

            // Ketika dropdown pemasok berubah
            $('#supplierSelect').change(function() {
                var selectedSupplier = $(this).val();
                currentSelections.supplier = selectedSupplier;

                if (selectedSupplier) {
                    $('#productForm').removeClass('d-none');
                    loadSupplierProducts(selectedSupplier);
                } else {
                    $('#productForm').addClass('d-none');
                }
            });

            // Function to calculate grand total
            function calculateGrandTotal() {
                let grandTotal = 0;
                $('.totalHargaInput').each(function() {
                    grandTotal += parseRupiah($(this).val());
                });

                // Update the grand total display
                $('.text-black').text('Total: ' + formatRupiahDisplay(grandTotal));
                // Update the hidden input with ONLY the number value
                // Update the hidden input with clean number value
                $('input[name="total_semua_harga"]').val(formatRupiah(grandTotal));
                return grandTotal;
            }

            function loadSupplierProducts(supplierId) {
                var url = '{{ route('get-products-by-supplier', ':supplierId') }}';
                url = url.replace(':supplierId', supplierId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('.productSelect').each(function() {
                            let currentProductId = $(this).val();
                            $(this).empty().append(
                                '<option disabled selected>Pilih Produk</option>');
                            $.each(response, function(key, product) {
                                $(this).append('<option value="' + product.id + '" ' +
                                    (currentProductId == product.id ? 'selected' :
                                        '') + '>' +
                                    product.nama + '</option>');
                            }.bind(this));

                            // Reinitialize Select2
                            $(this).trigger('change');
                        });
                    },
                    error: function(xhr) {
                        console.log('Error loading products: ', xhr);
                    }
                });
            }

            function loadProductVariants(productId, $container) {
                var url = '{{ route('get-variant-by-product', ':productId') }}';
                url = url.replace(':productId', productId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const $variantSelect = $container.find('.variantSelect');
                        let currentVariantId = $variantSelect.val(); // Save current selection
                        $variantSelect.empty().append(
                            '<option disabled selected>Pilih Varian</option>');
                        $.each(response, function(key, variant) {
                            $variantSelect.append('<option value="' + variant.id + '" ' +
                                (currentVariantId == variant.id ? 'selected' : '') + '>' +
                                variant.nama + '</option>');
                        });

                        // Re-trigger change event after populating options
                        $variantSelect.trigger('change');
                    },
                    error: function(xhr) {
                        console.log('Error loading variants: ', xhr);
                    }
                });
            }

            function loadSubVariants(variantId, $container) {
                var url = '{{ route('get-sub-variant-by-variant', ':variantId') }}';
                url = url.replace(':variantId', variantId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const $subVariantSelect = $container.find('.subVariantSelect');
                        let currentSubVariantId = $subVariantSelect.val(); // Save current selection
                        $subVariantSelect.empty().append(
                            '<option disabled selected>Pilih Sub-Varian</option>');
                        $.each(response, function(key, subVariant) {
                            $subVariantSelect.append('<option value="' + subVariant.id + '" ' +
                                (currentSubVariantId == subVariant.id ? 'selected' : '') +
                                '>' +
                                subVariant.nama + '</option>');
                        });

                        // Re-trigger change event after populating options
                        $subVariantSelect.trigger('change');
                    },
                    error: function(xhr) {
                        console.log('Error loading sub-variants: ', xhr);
                    }
                });
            }

            function loadSubVariantPrices(subVariantId, $container) {
                var url = '{{ route('get-prices-by-subvariant', ':subVariantId') }}';
                url = url.replace(':subVariantId', subVariantId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const $hargaInput = $container.find('.hargaInput');

                        // Format harga_beli as Rupiah
                        const formattedHargaBeli = formatRupiah(response.harga_beli);
                        $hargaInput.val(formattedHargaBeli);

                        // Calculate initial total
                        calculateTotal($container);
                    },
                    error: function(xhr) {
                        console.log('Error loading prices: ', xhr);
                    }
                });
            }

            // Function to bind events to select elements
            function bindSelectEvents($container) {
                // Product select change event
                $container.find('.productSelect').change(function() {
                    const $this = $(this);
                    const selectedProduct = $this.val();
                    const repeaterId = $this.closest('[data-repeater-item]').data('repeater-item');

                    if (selectedProduct) {
                        currentSelections.products[repeaterId] = selectedProduct;
                        loadProductVariants(selectedProduct, $this.closest('[data-repeater-item]'));
                    }
                });

                // Variant select change event
                $container.find('.variantSelect').change(function() {
                    const $this = $(this);
                    const selectedVariant = $this.val();
                    const repeaterId = $this.closest('[data-repeater-item]').data('repeater-item');

                    if (selectedVariant) {
                        currentSelections.variants[repeaterId] = selectedVariant;
                        loadSubVariants(selectedVariant, $this.closest('[data-repeater-item]'));
                    }
                });

                // Sub-variant select change event
                $container.find('.subVariantSelect').change(function() {
                    const $this = $(this);
                    const selectedSubVariant = $this.val();
                    const repeaterId = $this.closest('[data-repeater-item]').data('repeater-item');

                    if (selectedSubVariant) {
                        currentSelections.subvariants[repeaterId] = selectedSubVariant;
                        loadSubVariantPrices(selectedSubVariant, $this.closest('[data-repeater-item]'));
                    }
                });

                // Quantity change event
                $container.find('.kuantitasInput').on('input', function() {
                    calculateTotal($(this).closest('[data-repeater-item]'));
                });
            }

            // Initialize form repeater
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

                    // Initialize Select2 on new elements
                    $newItem.find('.js-example-templating').each(function() {
                        $(this).select2({
                            templateResult: formatState,
                            templateSelection: formatSelection,
                            theme: 'bootstrap-5'
                        });
                    });

                    // If supplier is already selected, load products for new repeater
                    if (currentSelections.supplier) {
                        loadSupplierProducts(currentSelections.supplier);
                    }

                    // Set default quantity to 1 and calculate initial total
                    $newItem.find('.kuantitasInput').val(1);
                    calculateTotal($newItem);

                    // Bind change events for new select elements
                    bindSelectEvents($newItem);

                    // Check if the product is already selected and reload variants if necessary
                    const selectedProduct = $newItem.find('.productSelect').val();
                    if (selectedProduct) {
                        loadProductVariants(selectedProduct, $newItem);
                    }
                },
                hide: function(deleteElement) {
                    $(this).slideUp(deleteElement, function() {
                        $(this).remove();
                        calculateGrandTotal();
                    });
                }
            });

            // Initialize Select2
            $(".js-example-templating").select2({
                templateResult: formatState,
                templateSelection: formatSelection,
                theme: 'bootstrap-5'
            });

            // Bind events to initial elements
            bindSelectEvents($('.form-repeater'));

            // Format functions for Select2
            function formatState(state) {
                if (!state.id) return state.text;
                var imageUrl = $(state.element).data('image');
                if (imageUrl) {
                    return $('<span><img src="' + imageUrl +
                        '" class="rounded product-image me-2" width="30px" /> ' + state.text + '</span>');
                }
                return $('<span>' + state.text + '</span>');
            }

            function formatSelection(state) {
                if (!state.id) return state.text;
                var imageUrl = $(state.element).data('image');
                if (imageUrl) {
                    return $('<span><img src="' + imageUrl +
                        '" class="rounded product-image me-2" width="30px" /> ' + state.text + '</span>');
                }
                return $('<span>' + state.text + '</span>');
            }
        });
    </script>



    <!-- flatpickr -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script>
        $(document).ready(function() {
            flatpickr(".flatPickr");
            flatpickr("#tanggal_pembelian", {
                dateFormat: "Y-m-d", // Format tanggal menjadi dd/mm/yyyy
                onChange: function(selectedDates, dateStr) {
                    const purchaseDateDisplay = document.getElementById('purchase_date_display');
                    purchaseDateDisplay.innerText = "Purwakarta, " +
                        dateStr; // Tampilkan dateStr yang sudah diformat
                }
            });
        });
    </script>

    <!-- / quill -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/quill/quill.js"></script>
    <script>
        const quill = new Quill('#description', {
            theme: 'snow'
        });
        // Update the hidden input field when the content changes
        quill.on('text-change', function() {
            const html = quill.root.innerHTML;
            document.getElementById('quill_html').value = html;
        });
    </script>

    <!-- / dropzone -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/forms-file-upload.js"></script>
@endpush
