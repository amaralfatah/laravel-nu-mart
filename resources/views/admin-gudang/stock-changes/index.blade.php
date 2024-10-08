@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Perubahaan Stok</h3>
            <button type="button"
                class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold"
                data-bs-toggle="modal" data-bs-target="#modalFormLaporanStokMultiple">
                <i data-feather="plus" class="me-2"></i>
                Tambah Penyesuaian Stok
            </button>
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">

                <div>
                    <!-- alert -->
                    @component('components.alert', ['type' => 'success', 'message' => 'Mainnya hebat!'])
                    @endcomponent

                    <!-- modal -->
                    @component('components.confirmation-modal', [
                        'message' => 'Apakah yakin menghapus laporan stok ini?',
                        'modalId' => 'confirmationModal',
                        'title' => 'Konfirmasi Hapus Laporan Stok',
                    ])
                    @endcomponent
                    @include('admin-gudang.stock-changes.partials.modal-add-form-multiple')
                </div>

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <!-- filter -->
                    <form class="dt_adv_search">
                        <div class="d-flex gap-2">
                            <div class="col-md-4">
                                <select id="alasan-filter" class="form-select js-example-templating">
                                    <option selected value="">Semua Alasan</option>
                                    <option value="Kadaluarsa">
                                        Kadaluarsa</option>
                                    <option value="Rusak"> Rusak
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select id="status-filter" class="form-select js-example-templating" name="supplier">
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
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <!-- product -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/3.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Playstation 4</h6>
                                        </div>
                                    </div>

                                </td>
                                <td>Kadaluarsa</td>
                                <td><span class="badge bg-label-order-sent-custom">Digudang</span></td>
                                <td>10 Oktober 2024</td>
                            </tr>

                            <!-- product -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M1</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rusak</td>
                                <td><span class="badge bg-label-order-finish-custom">Dikembalikan</span></td>
                                <td>12 Oktober 2024</td>

                            </tr>

                            <!-- product -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Iphone 14 Pro Max</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Expired</td>
                                <td><span class="badge bg-label-order-sent-custom">Digudang</span></td>
                                <td>9 September 2024</td>
                            </tr>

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
    <script>
        $(document).ready(function() {

            $(".js-example-templating").select2({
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
        });
    </script>

    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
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
                $('#collection-filter').val('');
                $('#supplier-filter').val('');

                // Trigger perubahan tampilan select agar dropdown menampilkan 'Semua Status' dan 'Semua Pemasok'
                $('#collection-filter').trigger('change');
                $('#supplier-filter').trigger('change');

                // Hapus semua filter dan tampilkan semua data
                table.search('').columns().search('').draw();
            });
        });
    </script>

    <!-- / jquery repeater -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script>
        $(document).ready(function() {
            //repeater
            $('.form-repeater').repeater({
                isFirstItemUndeletable: true,
                defaultValues: {
                    'text-input': ''
                },

                show: function() {
                    $(this).slideDown();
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

            // Event ketika tombol Simpan diklik
            $('#btn_save_multiple').on('click', function() {
                // Reset semua elemen repeater
                $('[data-repeater-item]').slice(1).empty();
            });

            // Event ketika tombol batal diklik
            $('#btn_cancel_multiple').on('click', function() {
                // Reset semua elemen repeater
                $('[data-repeater-item]').slice(1).empty();
            });
        });
    </script>
@endpush
