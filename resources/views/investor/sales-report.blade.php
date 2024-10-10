@extends('layouts.app')
@section('title', 'Laporan Penjualan - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Laporan Penjualan</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex justify-content-end">
                        <div class="col-md-4">
                            <input type="text" name="dates" class="form-control" placeholder="Pilih Rentang Tanggal"
                                readonly>
                        </div>
                    </div>
                </form>
                <!-- filter -->

                <!-- / table laporan penjualan -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select_all"></th>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <!-- produk -->
                            <tr>
                                <td></td>
                                <td>#2432452534</td>
                                <td>03-10-2024</td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Anggur Biru</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
                            </tr>
                            <!-- produk -->
                            <tr>
                                <td></td>
                                <td>#2432452534</td>
                                <td>08-10-2024</td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/3.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Anggur Ungu</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
                            </tr>
                            <!-- produk -->
                            <tr>
                                <td></td>
                                <td>#2432452534</td>
                                <td>08-10-2024</td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Anggur Orange</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
                            </tr>
                            <!-- produk -->
                            <tr>
                                <td></td>
                                <td>#2432452534</td>
                                <td>03-10-2024</td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Anggur Biru</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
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

    <!-- / datatables -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/fixedColumns.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/select.datatables.css">

    <!-- daterangepicker -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.css" />
@endpush

@push('scripts')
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

    <!-- daterangepicker -->
    <script type="text/javascript" src="{{ asset('sneat') }}/assets/vendor/libs/moment/moment.js"></script>
    <script type="text/javascript" src="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.min.js">
    </script>

    <!-- / datatables -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/fixedColumns.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.select.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/select.datatables.js"></script>

    <!-- / export pdf and excel -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.buttons.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/buttons.datatables.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/jszip.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/pdfmake.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/vfs_fonts.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/buttons.html5.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/buttons.print.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable({
                columnDefs: [{
                    orderable: false,
                    className: 'select-checkbox',
                    targets: 0
                }],
                fixedColumns: {
                    start: 2
                },
                order: [
                    [1, 'asc']
                ],
                scrollCollapse: true,
                scrollX: true,
                select: {
                    style: 'multi',
                    selector: 'td:first-child'
                },
                layout: {
                    topStart: {
                        buttons: [{
                                extend: 'excelHtml5',
                                text: 'Export Excel',
                                className: 'btn btn-primary-custom',
                                exportOptions: {
                                    modifier: {
                                        selected: true // Hanya ekspor data yang dipilih
                                    }
                                }
                            },
                            {
                                extend: 'pdfHtml5',
                                text: 'Export PDF',
                                className: 'btn btn-primary-custom',
                                exportOptions: {
                                    modifier: {
                                        selected: true // Hanya ekspor data yang dipilih
                                    }
                                }
                            }
                        ]
                    }
                }
            });

            // Handle click on "Select all" control
            $('#select_all').on('click', function() {
                if (this.checked) {
                    table.rows().select(); // Select all rows
                } else {
                    table.rows().deselect(); // Deselect all rows
                }
            });

            // Handle row selection individually
            table.on('select deselect', function() {
                var allRowsSelected = table.rows({
                    selected: true
                }).count() === table.rows().count();
                $('#selectAll').prop('checked', allRowsSelected); // Update the select-all checkbox state
            });

            // Inisialisasi Daterangepicker
            $('input[name="dates"]').daterangepicker({
                opens: 'left',
                autoUpdateInput: false,
                locale: {
                    format: 'DD-MM-YYYY',
                    cancelLabel: 'Clear', // Label untuk tombol Clear
                    placeholder: 'Pilih Rentang Tanggal'
                },
            }, function(start, end) {
                // Diperlukan saat pengguna memilih rentang tanggal
                table.draw(); // Refresh DataTable
            });

            // Filter custom untuk DataTable
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                // Ambil tanggal dari kolom ke-4 (indeks 1)
                var date = data[2]; // Ambil data tanggal dari kolom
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
@endpush
