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
            // Ketika dropdown pemasok berubah
            $('#supplierSelect').change(function() {
                var selectedSupplier = $(this).val(); // Ambil nilai pemasok yang dipilih

                // Jika pemasok dipilih, tampilkan form produk pemasok
                if (selectedSupplier) {
                    $('#productForm').removeClass('d-none'); // Tampilkan form produk pemasok
                    loadSupplierProducts(selectedSupplier); // Muat produk pemasok

                } else {
                    $('#productForm').addClass('d-none'); // Sembunyikan form produk pemasok
                }
            });
            // Fungsi untuk memuat produk pemasok
            function loadSupplierProducts(supplierId) {
                var url = '{{ route('get-products-by-supplier', ':supplierId') }}';
                url = url.replace(':supplierId', supplierId);

                // Lakukan AJAX request untuk mendapatkan produk dari pemasok
                $.ajax({
                    url: url, // Ganti dengan URL yang sesuai
                    method: 'GET',
                    success: function(response) {
                        // Kosongkan dan isi ulang dropdown produk
                        var $productSelect = $('.productSelect');
                        var $kuantitasInput = $('.kuantitasInput');
                        var $hargaInput = $('.hargaInput');
                        var $totalHargaInput = $('.totalHargaInput');

                        $productSelect.empty();
                        $productSelect.append('<option disabled selected>Pilih Produk</option>');
                        // Tambahkan opsi produk baru
                        $.each(response, function(index, product) {
                            $productSelect.append($('<option>', {
                                value: product.id,
                                text: product.nama,
                                'data-image': product.image_url,
                                'data-type': 'product'
                            }));

                        });

                        // Reinisialisasi Select2 untuk dropdown produk
                        $productSelect.select2({
                            templateResult: formatState,
                            templateSelection: formatSelection,
                            theme: 'bootstrap-5'
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading supplier products:", error);
                    }
                });
            }

            //repeater
            $('.form-repeater').repeater({

                defaultValues: {
                    'text-input': ''
                },
                repeaters: [{
                    selector: '.inner-repeater',
                    isFirstItemUndeletable: true,
                }],

                show: function() {
                    $(this).slideDown();
                    // Jika ada pemasok yang sudah dipilih, muat produknya
                    var selectedSupplier = $('#supplierSelect').val();
                    if (selectedSupplier) {
                        loadSupplierProducts(selectedSupplier);
                    }
                    $(this).find('.js-example-templating').select2({
                        templateResult: formatState, // Format dropdown
                        templateSelection: formatSelection, // Format opsi yang terpilih
                        theme: 'bootstrap-5' // Menggunakan tema Bootstrap 5
                    });
                },
                hide: function(deleteElement) {
                    $(this).slideUp(deleteElement, function() {
                        $(this).remove(); // Hapus elemen dari DOM
                        setTimeout(function() {

                        }, 100); // Beri sedikit jeda untuk memastikan DOM terupdate
                    });

                },
                ready: function(setIndexes) {

                    // Atur variabel variantCount
                },


            });

            // select2
            $(".js-example-templating").select2({
                templateResult: formatState, // Format dropdown
                templateSelection: formatSelection, // Format opsi yang terpilih
                theme: 'bootstrap-5'
            });

            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                // Cek apakah opsi adalah produk atau user (misalnya berdasarkan nilai ID atau value)
                var isProduct = $(state.element).data('type') ===
                    'product'; // Atur berdasarkan tipe (produk atau user)

                if (imageUrl) {
                    var $state;
                    if (isProduct) {
                        // Jika produk, gunakan gambar kotak
                        $state = $('<span><img src="' + imageUrl +
                            '" class="rounded product-image me-2" width="30px" /> ' +
                            state.text + '</span>');
                    } else {
                        // Jika user, gunakan gambar bulat
                        $state = $('<span><img src="' + imageUrl +
                            '" class="rounded-circle me-2" width="30px" /> ' + state.text + '</span>');
                    }
                } else {
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

            function formatSelection(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID (placeholder), tampilkan teks saja
                }

                var imageUrl = $(state.element).data('image');
                var isProduct = $(state.element).data('type') ===
                    'product'; // Atur berdasarkan tipe (produk atau user)

                var $state;
                if (imageUrl) {
                    if (isProduct) {
                        $state = $('<span><img src="' + imageUrl + '" class="rounded me-2" width="30px" />' +
                            state.text + '</span>');
                    } else {
                        $state = $('<span><img src="' + imageUrl + '" class="rounded-circle me-2" width="30px" />' +
                            state.text + '</span>');
                    }
                } else {
                    $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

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

    <!-- / quill -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/quill/quill.js"></script>
    <script>
        const quill = new Quill('#description', {
            theme: 'snow'
        });
    </script>

    <!-- / dropzone -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/forms-file-upload.js"></script>
@endpush
