@extends('layouts.app')
@section('title', 'Laporan Transaksi Pemasukan - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-start">
            <h3 class="fw-bold fs-1 text-black">Laporan Transaksi Pengeluaran</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">
                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-3">
                            <select id="financial-account-filter" class="form-select js-example-templating">
                                <option value="">Semua Jenis Akun Keuangan</option>
                                <option value="Tunai">Tunai</option>
                                <option value="Non Tunai">Non Tunai</option>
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
                                <th>Tanggal</th>
                                <th>Nama Transaksi</th>
                                <th>Nilai</th>
                                <th>Akun Keuangan</th>
                                <th>Vendor</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <!-- data pemasuka -->
                            <tr>
                                <td>10-10-2024</td>
                                <td>Investasi</td>
                                <td>Rp. 1000.000</td>
                                <td>Tunai</td>
                                <td>Dilan</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, obcaecati?</td>
                            </tr>
                            <!-- data pemasuka -->
                            <tr>
                                <td>10-10-2024</td>
                                <td>Investasi</td>
                                <td>Rp. 1000.000</td>
                                <td>Non Tunai</td>
                                <td>Asep</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, obcaecati?</td>
                            </tr>
                            <!-- data pemasuka -->
                            <tr>
                                <td>10-10-2024</td>
                                <td>Investasi</td>
                                <td>Rp. 1000.000</td>
                                <td>Tunai</td>
                                <td>Ronaldo</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, obcaecati?</td>
                            </tr>
                            <!-- data pemasuka -->
                            <tr>
                                <td>10-10-2024</td>
                                <td>Investasi</td>
                                <td>Rp. 1000.000</td>
                                <td>Non Tunai</td>
                                <td>Yadi</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, obcaecati?</td>
                            </tr>
                            <!-- data pemasuka -->
                            <tr>
                                <td>10-10-2024</td>
                                <td>Investasi</td>
                                <td>Rp. 1000.000</td>
                                <td>Tunai</td>
                                <td>Supri</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, obcaecati?</td>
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
            $('#financial-account-filter').on('change', function() {
                var financialAccount = $(this).val();

                // Filter berdasarkan kolom ke-2 (index ke-1) yang merupakan kolom "Nama Pemasok"
                if (financialAccount) {
                    table.column(3).search(financialAccount).draw();
                } else {
                    table.column(3).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });


            // Event listener untuk reset filter
            $('#reset-filters').on('click', function() {
                // Reset dropdown ke nilai default
                $('#financial-account-filter').val('');
                $('input[name="dates"]').val('');

                // Trigger perubahan tampilan select agar dropdown menampilkan 'Semua Status' dan 'Semua Pemasok'
                $('#financial-account-filter').trigger('change');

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
