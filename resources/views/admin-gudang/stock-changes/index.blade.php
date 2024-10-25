@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Perubahaan Stok</h3>
            @if (Request::is('admingudang*'))
                <button type="button"
                    class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold"
                    data-bs-toggle="modal" data-bs-target="#modalFormLaporanStokMultiple">
                    <i data-feather="plus" class="me-2"></i>
                    Tambah Penyesuaian Stok
                </button>
            @endif
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">

                @if (Request::is('admingudang*'))
                    <div>
                        <!-- alert -->
                        @if ($errors->any())
                            @foreach ($errors->all() as $error)
                                @include('components.alert', [
                                    'type' => 'danger',
                                    'message' => $error,
                                ])
                            @endforeach
                        @endif

                        @if (session('success'))
                            @component('components.alert', [
                                'type' => 'success',
                                'message' => session('success'),
                            ])
                            @endcomponent
                        @endif

                        <!-- modal -->
                        @component('components.confirmation-modal', [
                            'message' => 'Apakah yakin menghapus laporan stok ini?',
                            'modalId' => 'confirmationModal',
                            'title' => 'Konfirmasi Hapus Laporan Stok',
                        ])
                        @endcomponent
                        @include('admin-gudang.stock-changes.partials.modal-add-form-multiple')
                    </div>
                @endif

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <!-- filter -->
                    <form class="dt_adv_search">
                        <div class="d-flex gap-2">
                            <div class="col-md-4">
                                <select id="alasan-filter" class="form-select js-example-templating2">
                                    <option selected value="">Semua Alasan</option>
                                    <option value="Kadaluarsa">
                                        Kadaluarsa</option>
                                    <option value="Rusak"> Rusak
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select id="status-filter" class="form-select js-example-templating2" name="supplier">
                                    <option selected value=""> Semua Status</option>
                                    <option value="Dikembalikan">
                                        Dikembalikan</option>
                                    <option value="Digudang"> Digudang
                                    </option>

                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="reset-filters" class="btn btn-primary-custom">Reset
                                    Filter</button>
                            </div>
                        </div>
                    </form>
                    <!-- filter -->
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Variasi</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Kuantitas</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($penyesuaianStok as $item)
                                <!-- product -->
                                <tr>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('fotoproduk/' . $item->fotoProduk[0]->nama) }}"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">{{ $item->produk->nama }} 4</h6>
                                            </div>
                                        </div>

                                    </td>
                                    <td>{{ $item->variasi->nama }} - {{ $item->subvariasi->nama }}</td>
                                    <td>{{ $item->alasan }}</td>
                                    <td><span
                                            class="badge {{ $item->status === 'Dikembalikan' ? ' bg-label-order-finish-custom' : ' bg-label-order-sent-custom' }}">{{ $item->status }}</span>
                                    </td>
                                    <td>{{ $item->kuantitas }}</td>
                                    <td>{{ $item->created_at }}</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
@endsection

@push('styles')
    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">

    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <!-- / jquery repeater -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script>
        $(document).ready(function() {
            // Fungsi untuk memuat produk berdasarkan supplier
            function loadSupplierProducts(supplierId, $productSelect) {
                var url = '{{ route('get-products-by-supplier', ':supplierId') }}';
                url = url.replace(':supplierId', supplierId);

                // Reset dan disable product select sementara loading
                $productSelect.prop('disabled', true);

                // AJAX request untuk mendapatkan produk dari supplier
                $.ajax({
                    url: url,
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // Kosongkan dropdown produk
                        $productSelect.empty();
                        $productSelect.append(
                            '<option value="" disabled selected>Pilih Produk</option>');

                        // Tambahkan opsi produk baru
                        if (response && response.length > 0) {
                            $.each(response, function(index, product) {
                                $productSelect.append($('<option>', {
                                    value: product.id,
                                    text: product.nama,
                                    'data-image': product.image_url,
                                    'data-type': 'product'
                                }));
                            });
                        } else {
                            $productSelect.append(
                                '<option value="" disabled>Tidak ada produk tersedia</option>');
                        }

                        // Enable kembali product select
                        $productSelect.prop('disabled', false);

                        // Re-inisialisasi select2
                        initializeSelect2($productSelect);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading supplier products:", error);
                        $productSelect.empty()
                            .append(
                                '<option value="" disabled selected>Error loading products</option>');
                        $productSelect.prop('disabled', false);
                    }
                });
            }

            // Fungsi untuk memuat varian berdasarkan produk
            function loadProductVariants(productId, $variantSelect) {
                var url = '{{ route('get-variant-by-product', ':productId') }}';
                url = url.replace(':productId', productId);

                // Reset dan disable variant select sementara loading
                $variantSelect.prop('disabled', true);

                // AJAX request untuk mendapatkan varian dari produk
                $.ajax({
                    url: url,
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // Kosongkan dropdown varian
                        $variantSelect.empty();
                        $variantSelect.append(
                            '<option value="" disabled selected>Pilih Varian</option>');

                        // Tambahkan opsi varian baru
                        if (response && response.length > 0) {
                            $.each(response, function(index, variant) {
                                $variantSelect.append($('<option>', {
                                    value: variant.id,
                                    text: variant.nama,
                                    'data-type': 'variant'
                                }));
                            });
                        } else {
                            $variantSelect.append(
                                '<option value="" disabled>Tidak ada varian tersedia</option>');
                        }

                        // Enable kembali variant select
                        $variantSelect.prop('disabled', false);

                        // Re-inisialisasi select2
                        initializeSelect2($variantSelect);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading product variants:", error);
                        $variantSelect.empty()
                            .append(
                                '<option value="" disabled selected>Error loading variants</option>');
                        $variantSelect.prop('disabled', false);
                    }
                });
            }

            // Fungsi untuk memuat subvarian berdasarkan varian
            function loadVariantSubVariants(variantId, $subVariantSelect) {
                var url = '{{ route('get-sub-variant-by-variant', ':variantId') }}';
                url = url.replace(':variantId', variantId);

                // Reset dan disable subvariant select sementara loading
                $subVariantSelect.prop('disabled', true);

                // AJAX request untuk mendapatkan subvarian dari varian
                $.ajax({
                    url: url,
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // Kosongkan dropdown subvarian
                        $subVariantSelect.empty();
                        $subVariantSelect.append(
                            '<option value="" disabled selected>Pilih Subvarian</option>');

                        // Tambahkan opsi subvarian baru
                        if (response && response.length > 0) {
                            $.each(response, function(index, subvariant) {
                                $subVariantSelect.append($('<option>', {
                                    value: subvariant.id,
                                    text: subvariant.nama,
                                    'data-type': 'subvariant'
                                }));
                            });
                        } else {
                            $subVariantSelect.append(
                                '<option value="" disabled>Tidak ada subvarian tersedia</option>');
                        }

                        // Enable kembali subvariant select
                        $subVariantSelect.prop('disabled', false);

                        // Re-inisialisasi select2
                        initializeSelect2($subVariantSelect);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading variant subvariants:", error);
                        $subVariantSelect.empty()
                            .append(
                                '<option value="" disabled selected>Error loading subvariants</option>'
                            );
                        $subVariantSelect.prop('disabled', false);
                    }
                });
            }


            // Fungsi untuk inisialisasi Select2
            function initializeSelect2($element) {
                $element.select2({
                    dropdownParent: $('#modalFormLaporanStokMultiple'),
                    templateResult: formatState,
                    templateSelection: formatSelection,
                    theme: 'bootstrap-5',
                    width: '100%', // Memastikan lebar konsisten
                    placeholder: 'Pilih option',
                    allowClear: true
                });
            }

            // Fungsi untuk menangani perubahan supplier dan memuat produk
            function handleSupplierChange() {
                $(document).on('change', '[name*="[user_id]"]', function() {
                    var $supplierSelect = $(this);
                    var $productSelect = $supplierSelect.closest('[data-repeater-item]').find(
                        '[name*="[produk_id]"]');
                    var selectedSupplier = $supplierSelect.val();

                    if (selectedSupplier) {
                        loadSupplierProducts(selectedSupplier, $productSelect);
                    } else {
                        $productSelect.empty()
                            .append(
                                '<option value="" disabled selected>Pilih supplier terlebih dahulu</option>'
                            )
                            .trigger('change');
                    }
                });
            }

            // Fungsi untuk menangani perubahan produk dan memuat varian
            function handleProductChange() {
                $(document).on('change', '[name*="[produk_id]"]', function() {
                    var $productSelect = $(this);
                    var $variantSelect = $productSelect.closest('[data-repeater-item]').find(
                        '[name*="[varian_id]"]');
                    var selectedProduct = $productSelect.val();

                    if (selectedProduct) {
                        loadProductVariants(selectedProduct, $variantSelect);
                    } else {
                        $variantSelect.empty().append(
                            '<option value="" disabled selected>Pilih produk terlebih dahulu</option>');
                    }
                });
            }

            // Fungsi untuk menangani perubahan varian dan memuat sub-varian
            function handleVariantChange() {
                $(document).on('change', '[name*="[varian_id]"]', function() {
                    var $variantSelect = $(this);
                    var $subVariantSelect = $variantSelect.closest('[data-repeater-item]').find(
                        '[name*="[sub_varian_id]"]');
                    var selectedVariant = $variantSelect.val();

                    if (selectedVariant) {
                        loadVariantSubVariants(selectedVariant, $subVariantSelect);
                    } else {
                        $subVariantSelect.empty().append(
                            '<option value="" disabled selected>Pilih varian terlebih dahulu</option>');
                    }
                });
            }


            // Helper functions untuk format select2 dengan gambar
            function formatState(state) {
                if (!state.id) {
                    return state.text;
                }

                var $state = $('<span></span>');
                var imageUrl = $(state.element).data('image');
                var isProduct = $(state.element).data('type') === 'product';

                if (imageUrl) {
                    var imgClass = isProduct ? 'rounded' : 'rounded-circle';
                    $state.append(
                        $('<img>', {
                            src: imageUrl,
                            class: imgClass + ' me-2',
                            width: '30px'
                        })
                    );
                }

                $state.append(state.text);
                return $state;
            }

            function formatSelection(state) {
                return formatState(state); // Menggunakan fungsi yang sama untuk konsistensi
            }

            // Repeater setup
            $('.form-repeater').repeater({
                defaultValues: {
                    'text-input': ''
                },
                repeaters: [{
                    selector: '.inner-repeater',
                    isFirstItemUndeletable: true,
                }],
                show: function() {
                    var $newItem = $(this);
                    $newItem.slideDown();

                    // Inisialisasi semua select2 dalam item baru
                    $newItem.find('.js-example-templating').each(function() {
                        initializeSelect2($(this));
                    });
                },
                hide: function(deleteElement) {
                    $(this).slideUp(deleteElement);
                },
            });

            // Inisialisasi awal
            $('.js-example-templating').each(function() {
                initializeSelect2($(this));
            });

            // Pasang event handler untuk supplier change
            handleSupplierChange();
            handleProductChange();
            handleVariantChange();

        });
    </script>

    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            $(".js-example-templating2").select2({
                templateResult: formatState,
                templateSelection: formatSelection,
                theme: 'bootstrap-5'
            });

            // Fungsi untuk menampilkan opsi dengan atau tanpa gambar
            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                if (imageUrl) {
                    // Jika ada gambar, tampilkan gambar dan teks
                    var $state = $(
                        '<span><img src="' + imageUrl + '" class="rounded-circle" width="30px" /> ' +
                        state.text + '</span>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

            // Fungsi untuk menampilkan gambar di opsi yang dipilih
            function formatSelection(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID (placeholder), tampilkan teks saja
                }

                var imageUrl = $(state.element).data('image'); // Ambil URL gambar dari data-image
                if (imageUrl) {
                    var $state = $(
                        '<span><img src="' + imageUrl +
                        '" class="rounded-circle me-2" width="30px" />' +
                        state.text + '</span>'
                    );
                } else {
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

            // Inisialisasi DataTable
            var table = $('#myTable').DataTable();
            // Event listener untuk filter berdasarkan koleksi
            $('#alasan-filter').on('change', function() {
                var alasan = $(this).val();

                // Filter berdasarkan kolom ke-2 (index ke-1) yang merupakan kolom "Nama Pemasok"
                if (alasan) {
                    table.column(1).search(alasan).draw();
                } else {
                    table.column(1).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            // Event listener untuk filter berdasarkan supplier
            $('#status-filter').on('change', function() {
                var status = $(this).val();

                // Filter berdasarkan kolom ke-3 (index ke-2) yang merupakan kolom "Nama Pemasok"
                if (status) {
                    table.column(2).search(status).draw();
                } else {
                    table.column(2).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            // Event listener untuk reset filter
            $('#reset-filters').on('click', function() {
                // Reset dropdown ke nilai default
                $('#alasan-filter').val('');
                $('#status-filter').val('');

                // Trigger perubahan tampilan select agar dropdown menampilkan 'Semua Status' dan 'Semua Pemasok'
                $('#alasan-filter').trigger('change');
                $('#status-filter').trigger('change');

                // Hapus semua filter dan tampilkan semua data
                table.search('').columns().search('').draw();
            });
        });
    </script>

    <script>
        document.getElementById('btn_save_multiple').addEventListener('click', function() {
            // Submit form secara manual
            document.querySelector('#modalFormLaporanStokMultiple form').submit();
        });
    </script>
@endpush
