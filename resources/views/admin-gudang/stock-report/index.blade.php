@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Laporan Stok</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">

                @if (Request::is('admin*'))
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
                        @include('admin-gudang.stock-report.partials.modal-add-form-control')
                    </div>
                @endif

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <!-- filter -->
                    <form class="dt_adv_search">
                        <div class="d-flex gap-2">
                            <div class="col-md-4">
                                <select id="collection-filter" class="form-select js-example-templating">
                                    <option selected value="">Semua Koleksi</option>
                                    <option value="Reza Arab">
                                        Elektronik</option>
                                    <option value="Upin"> Peralatan Rumah Tangga
                                    </option>
                                    <option value="Ipin"> Otomotif
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select id="supplier-filter" class="form-select js-example-templating" name="supplier">
                                    <option selected value=""> Semua Pemasok</option>
                                    <option value="Reza Arab" data-image="{{ asset('sneat') }}/assets/img/avatars/6.png">
                                        Reza Arab</option>
                                    <option value="Upin" data-image="{{ asset('sneat') }}/assets/img/avatars/1.png"> Dedy
                                        Core
                                    </option>
                                    <option value="Ipin" data-image="{{ asset('sneat') }}/assets/img/avatars/7.png"> Ipin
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
                                <th>Koleksi</th>
                                <th>Pemasok</th>
                                <th>Stok Minimal</th>
                                <th>Stok Terkini</th>
                                <th>Harga Jual</th>
                                <th>Harga Beli</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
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
                                <td>Makanan</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ipin</span>
                                </td>
                                <td>10</td>
                                <td>63</td>
                                <td>Rp. 1.000.000</td>
                                <td>Rp. 1500.000</td>
                                <td>
                                    @if (Request::is('manager*'))
                                        <a href="{{ route('management-stock-report.show', 2) }}"
                                            class="text-secondary"><span><i data-feather="eye"></i></span></a>
                                    @endif
                                    @if (Request::is('admin*'))
                                        <a href="{{ route('stock-report.show', 2) }}" class="text-secondary"><span><i
                                                    data-feather="eye"></i></span></a>
                                    @endif
                                </td>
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
                                            <h6 class="text-heading mb-0">Asus ROG 11 </h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Makanan</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ipin</span>
                                </td>
                                <td>10</td>
                                <td>63</td>
                                <td>Rp. 1.000.000</td>
                                <td>Rp. 1500.000</td>
                                <td>
                                    @if (Request::is('manager*'))
                                        <a href="{{ route('management-stock-report.show', 2) }}"
                                            class="text-secondary"><span><i data-feather="eye"></i></span></a>
                                    @endif
                                    @if (Request::is('admin*'))
                                        <a href="{{ route('stock-report.show', 2) }}" class="text-secondary"><span><i
                                                    data-feather="eye"></i></span></a>
                                    @endif
                                </td>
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
                                            <h6 class="text-heading mb-0">Macbook Pro M2</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Makanan</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Upin</span>
                                </td>
                                <td>10</td>
                                <td>63</td>
                                <td>Rp. 1.000.000</td>
                                <td>Rp. 1500.000</td>
                                <td>
                                    @if (Request::is('manager*'))
                                        <a href="{{ route('management-stock-report.show', 2) }}"
                                            class="text-secondary"><span><i data-feather="eye"></i></span></a>
                                    @endif
                                    @if (Request::is('admin*'))
                                        <a href="{{ route('stock-report.show', 2) }}" class="text-secondary"><span><i
                                                    data-feather="eye"></i></span></a>
                                    @endif
                                </td>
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
            $('#collection-filter').on('change', function() {
                var collection = $(this).val();

                // Filter berdasarkan kolom ke-2 (index ke-1) yang merupakan kolom "Nama Pemasok"
                if (collection) {
                    table.column(1).search(collection).draw();
                } else {
                    table.column(1).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            // Event listener untuk filter berdasarkan supplier
            $('#supplier-filter').on('change', function() {
                var collection = $(this).val();

                // Filter berdasarkan kolom ke-3 (index ke-2) yang merupakan kolom "Nama Pemasok"
                if (collection) {
                    table.column(2).search(collection).draw();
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
@endpush
