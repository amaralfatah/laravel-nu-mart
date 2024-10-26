@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Pembelian</h3>

            @if (Request::is('admingudang*'))
                <a href="{{ route('pembelian-pemasok.create') }}"
                    class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold">
                    <i data-feather="plus" class="me-2"></i>
                    Tambah Order Pembelian
                </a>
            @endif
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">

                <!-- alert -->
                @if (Request::is('admingudang*'))
                    <div>
                        @component('components.alert', ['type' => 'success', 'message' => 'Mainnya hebat!'])
                        @endcomponent
                    </div>
                @endif

                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-3">
                            <select id="purchase-status-filter" class="form-select js-example-templating">
                                <option value="">Semua Status</option>
                                <option value="proses">proses</option>
                                <option value="selesai">selesai</option>
                            </select>
                        </div>
                        <div class="col-md-3">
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
                            <input type="text" name="dates" class="form-control" placeholder="Pilih Rentang Tanggal"
                                readonly>
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="reset-filters" class="btn btn-primary-custom">Reset Filter</button>
                        </div>
                    </div>
                </form>
                <!-- filter -->

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pemasok</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <tr>
                                <td>#2432452534</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Reza Arab</span>
                                </td>
                                <td>Rp. 1.000.000</td>
                                <td>03-10-2024</td>
                                <td><span class="badge bg-label-order-process-custom">Proses</span></td>
                                <td>
                                    @if (Request::is('manager*'))
                                        <a href="{{ route('management-pembelian-pemasok.show', 2) }}"
                                            class="text-secondary"><span><i data-feather="eye"></i></span></a>
                                    @endif
                                    @if (Request::is('admingudang*'))
                                        <a href="{{ route('pembelian-pemasok.show', 2) }}" class="text-secondary"><span><i
                                                    data-feather="eye"></i></span></a>
                                        <a href="{{ route('pembelian-pemasok.edit', 2) }}" class="text-secondary"><span><i
                                                    data-feather="edit-2"></i></span></a>
                                        <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                                data-feather="trash-2"></i></span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>#24324273736</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ayu Tinting</span>
                                </td>
                                <td>Rp. 2.500.000</td>
                                <td>28-09-2024</td>
                                <td><span class="badge bg-label-order-finish-custom">Selesai</span></td>
                                <td>
                                    @if (Request::is('manager*'))
                                        <a href="{{ route('management-pembelian-pemasok.show', 2) }}"
                                            class="text-secondary"><span><i data-feather="eye"></i></span></a>
                                    @endif
                                    @if (Request::is('admingudang*'))
                                        <a href="{{ route('pembelian-pemasok.show', 2) }}" class="text-secondary"><span><i
                                                    data-feather="eye"></i></span></a>
                                        <a href="{{ route('pembelian-pemasok.edit', 2) }}" class="text-secondary"><span><i
                                                    data-feather="edit-2"></i></span></a>
                                        <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                                data-feather="trash-2"></i></span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>#24324273736</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Dedy Corbuzer</span>
                                </td>
                                <td>Rp. 4.500.000</td>
                                <td>30-09-2024</td>
                                <td><span class="badge bg-label-order-finish-custom">Selesai</span></td>
                                <td>
                                    @if (Request::is('manager*'))
                                        <a href="{{ route('management-pembelian-pemasok.show', 2) }}"
                                            class="text-secondary"><span><i data-feather="eye"></i></span></a>
                                    @endif

                                    @if (Request::is('admingudang*'))
                                        <a href="{{ route('pembelian-pemasok.show', 2) }}" class="text-secondary"><span><i
                                                    data-feather="eye"></i></span></a>
                                        <a href="{{ route('pembelian-pemasok.edit', 2) }}" class="text-secondary"><span><i
                                                    data-feather="edit-2"></i></span></a>
                                        <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                                data-feather="trash-2"></i></span>
                                    @endif
                                </td>
                            </tr>
                            {{-- modal --}}
                            @include('admin-gudang.buying-supplies.partials.modal-confirmation')
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">

    <!-- daterangepicker -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.css" />
@endpush

@push('scripts')
    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">
    <!-- daterangepicker -->
    <script type="text/javascript" src="{{ asset('sneat') }}/assets/vendor/libs/moment/moment.js"></script>
    <script type="text/javascript" src="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.min.js">
    </script>


    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable({
                theme: 'bootstrap-5',
            });
            // Event listener untuk filter berdasarkan koleksi
            $('#purchase-status-filter').on('change', function() {
                var collection = $(this).val();

                // Filter berdasarkan kolom ke-2 (index ke-1) yang merupakan kolom "Nama Pemasok"
                if (collection) {
                    table.column(4).search(collection).draw();
                } else {
                    table.column(4).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            // Event listener untuk filter berdasarkan supplier
            $('#supplier-filter').on('change', function() {
                var collection = $(this).val();

                // Filter berdasarkan kolom ke-3 (index ke-2) yang merupakan kolom "Nama Pemasok"
                if (collection) {
                    table.column(1).search(collection).draw();
                } else {
                    table.column(1).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            // Event listener untuk reset filter
            $('#reset-filters').on('click', function() {
                // Reset dropdown ke nilai default
                $('#purchase-status-filter').val('');
                $('#supplier-filter').val('');
                $('input[name="dates"]').val('');

                // Trigger perubahan tampilan select agar dropdown menampilkan 'Semua Status' dan 'Semua Pemasok'
                $('#purchase-status-filter').trigger('change');
                $('#supplier-filter').trigger('change');

                // Hapus semua filter dan tampilkan semua data
                table.search('').columns().search('').draw();
            });

            // Inisialisasi Daterangepicker
            $('input[name="dates"]').daterangepicker({
                opens: 'left',
                autoUpdateInput: false,
                locale: {
                    format: 'DD-MM-YYYY',
                    cancelLabel: 'Clear', // Label untuk tombol Clear
                    placeholder: 'Pilih Rentang Tanggal'
                }
            }, function(start, end) {
                // Diperlukan saat pengguna memilih rentang tanggal
                table.draw(); // Refresh DataTable
            });


            // Filter custom untuk DataTable
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                // Ambil tanggal dari kolom ke-4 (indeks 3)
                var date = data[3]; // Ambil data tanggal dari kolom
                var formattedDate = moment(date, 'DD-MM-YYYY'); // Format tanggal menjadi objek moment

                // Dapatkan rentang tanggal dari Daterangepicker
                var startDate = $('input[name="dates"]').data('daterangepicker').startDate;
                var endDate = $('input[name="dates"]').data('daterangepicker').endDate;

                // Cek apakah input date kosong (cancel atau clear)
                if (!$('input[name="dates"]').val()) {
                    return true; // Jika kosong, tampilkan semua data
                }

                // Jika ada rentang tanggal yang dipilih
                if (startDate && endDate) {
                    // Return true jika tanggal berada di dalam rentang
                    return formattedDate.isBetween(startDate, endDate, undefined, '[]');
                }

                return true; // Tampilkan semua jika tidak ada filter tanggal
            });

            // Listener untuk memperbarui DataTable saat tanggal dipilih
            $('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format(
                    'DD-MM-YYYY'));
                table.draw();
            });

            $('input[name="dates"]').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                table.draw(); // Tampilkan semua data setelah clear

            });
        });
    </script>

    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>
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
@endpush
