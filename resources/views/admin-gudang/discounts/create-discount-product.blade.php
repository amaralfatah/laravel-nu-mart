@extends('layouts.app')
@section('title', 'Tambah Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Buat Diskon Produk</h3>
        </div>

        <!-- / alert -->
        @component('components.alert', ['type' => 'danger', 'message' => 'Semua form harus diisi!'])
        @endcomponent

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                @include('admin-gudang.discounts.partials.form-discount-product')
            </div>
        </div>
    </div>

    <!-- / modal -->
    @include('admin-gudang.discounts.partials.modal-select-product')
@endsection



@push('styles')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <!-- / datatables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/5.0.2/css/fixedColumns.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/select/2.1.0/css/select.dataTables.css">
@endpush

@push('scripts')
    <script>
        // Fungsi untuk menampilkan atau menyembunyikan input kode voucher
        document.addEventListener('DOMContentLoaded', function() {
            const radioRupiahDiskon = document.getElementById('radio_rupiah_diskon');
            const radioPersenDiskon = document.getElementById('radio_persen_diskon');
            const inputRupiahDiskon = document.getElementById('input_rupiah_diskon');
            const inputPersenDiskon = document.getElementById('input_persen_diskon');
            const fieldRupiahDiskon = document.getElementById('field_rupiah_diskon');
            const fieldPersenDiskon = document.getElementById('field_persen_diskon');
            const fieldMaxPotonganDiskon = document.getElementById('field_max_potongan_diskon');

            // Event listener ketika radio button berubah
            radioRupiahDiskon.addEventListener('change', function() {
                if (this.checked) {
                    inputRupiahDiskon.classList.remove('d-none'); // hapuskan d-none untuk menampilkan
                    inputPersenDiskon.classList.add('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldPersenDiskon.value = ''; // Reset (kosongkan) input persen diskon
                    fieldMaxPotonganDiskon.value = '' // Reset (kosongkan) input max potongan
                }
            });

            radioPersenDiskon.addEventListener('change', function() {
                if (this.checked) {
                    inputRupiahDiskon.classList.add('d-none'); // Tambahkan d-none untuk menampilkan
                    inputPersenDiskon.classList.remove('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldRupiahDiskon.value = ''; // Reset (kosongkan) input rupiah disko
                }
            });
        });
    </script>

    <!-- / datatables pilih produk-->
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/5.0.2/js/dataTables.fixedColumns.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/dataTables.select.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/dataTables.select.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/select.dataTables.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#pembelianSupplier').DataTable({
                columnDefs: [{
                    orderable: false,
                    // Menambahkan checkbox ke kolom pertama
                    render: function(data, type, row, meta) {
                        return '<input type="checkbox" class="row-checkbox" />';
                    },
                    targets: 0
                }],
                fixedColumns: {
                    start: 2
                },
                order: [
                    [1, 'asc']
                ],
                paging: false,
                info: false,
                ordering: false,
                scrollCollapse: true,
                scrollX: true,
                scrollY: 300,
                select: {
                    style: 'os',
                    selector: 'td:first-child'
                }
            });

            // Menangani event checkbox "Select All"
            $('#select-all').on('change', function() {
                var checked = $(this).is(':checked');
                // Set semua checkbox di baris sesuai dengan status "Select All"
                $('.row-checkbox').prop('checked', checked);

                // Pilih atau batalkan seleksi semua baris
                if (checked) {
                    table.rows().select();
                } else {
                    table.rows().deselect();
                }
            });

            // Menangani event checkbox di setiap baris
            $('#pembelianSupplier tbody').on('change', '.row-checkbox', function() {
                var checked = $(this).is(':checked');
                var row = table.row($(this).closest('tr'));

                // Jika checkbox dicentang, tambahkan baris ke seleksi, sebaliknya hapus
                if (checked) {
                    row.select();
                } else {
                    row.deselect();
                }

                // Periksa apakah semua checkbox di baris dicentang untuk memperbarui status "Select All"
                var allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
                $('#select-all').prop('checked', allChecked);
            });
        });
    </script>

    <!-- daterange picker -->
    <script>
        $(function() {
            $('input[name="discount_periode"]').daterangepicker({
                timePicker: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(32, 'hour'),
                locale: {
                    format: 'M/DD hh:mm A'
                }
            });
        });
    </script>
@endpush
