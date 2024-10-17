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
                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-2">
                            <select id="cashier-filter" class="form-select js-example-templating">
                                <option value="">Semua Kasir</option>
                                <option value="Upin">Upin</option>
                                <option value="Ipin">Ipin</option>
                                <option value="Mail">Mail</option>
                                <option value="Mei-mei">Mei-mei</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="investor-filter" class="form-select js-example-templating">
                                <option value="">Semua Investor</option>
                                <option value="Patrick">Patrick</option>
                                <option value="Spongebob">Spongebob</option>
                                <option value="Sandy">Sandy</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="supplier-filter" class="form-select js-example-templating" name="supplier">
                                <option selected value=""> Semua Pemasok</option>
                                <option value="Alucard">Alucard</option>
                                <option value="Layla"> Layla</option>
                                <option value="Miya"> Miya</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="dates" class="form-control" placeholder="Pilih Rentang Tanggal"
                                readonly>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="reset-filters" class="btn btn-primary-custom">Reset Filter</button>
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
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Total Harga</th>
                                <th>Pembeli</th>
                                <th>Kasir</th>
                                <th>investor</th>
                                <th>Pemasok</th>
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
                                <td>Rp 800.000</td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
                                <td>Ahmad Fauzi</td>
                                <td>Upin</td>
                                <td>Spongebob</td>
                                <td>Miya</td>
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
                                            <h6 class="text-heading mb-0">Anggur Pink</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp 900.000</td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
                                <td>Wahyu Adi</td>
                                <td>Ipin</td>
                                <td>Patrick</td>
                                <td>Alucard</td>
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
                                                    src="{{ asset('sneat') }}/assets/img/elements/3.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Anggur Orange</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp 980.000</td>
                                <td>Rp 1.000.000</td>
                                <td>Rp 1000</td>
                                <td>Rp 999.000</td>
                                <td>Amar</td>
                                <td>Mei-mei</td>
                                <td>Sandy</td>
                                <td>Alucard</td>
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

            // Event listener untuk filter berdasarkan investo
            $('#cashier-filter').on('change', function() {
                var cashier = $(this).val();

                // Filter berdasarkan kolom ke-3 (index ke-2) yang merupakan kolom "Nama Pemasok"
                if (cashier) {
                    table.column(9).search(cashier).draw();
                } else {
                    table.column(9).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });
            // Event listener untuk filter berdasarkan investo
            $('#investor-filter').on('change', function() {
                var investor = $(this).val();

                // Filter berdasarkan kolom ke-3 (index ke-2) yang merupakan kolom "Nama Pemasok"
                if (investor) {
                    table.column(10).search(investor).draw();
                } else {
                    table.column(10).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });
            // Event listener untuk filter berdasarkan supplier
            $('#supplier-filter').on('change', function() {
                var supplier = $(this).val();

                // Filter berdasarkan kolom ke-3 (index ke-2) yang merupakan kolom "Nama Pemasok"
                if (supplier) {
                    table.column(11).search(supplier).draw();
                } else {
                    table.column(11).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            // Event listener untuk reset filter
            $('#reset-filters').on('click', function() {
                // Reset dropdown ke nilai default
                $('#cashier-filter').val('');
                $('#investor-filter').val('');
                $('#supplier-filter').val('');
                $('input[name="dates"]').val('');

                // Trigger perubahan tampilan select agar dropdown menampilkan 'Semua Status' dan 'Semua Pemasok'
                $('#cashier-filter').trigger('change');
                $('#investor-filter').trigger('change');
                $('#supplier-filter').trigger('change');

                // Hapus semua filter dan tampilkan semua data
                table.search('').columns().search('').draw();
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
