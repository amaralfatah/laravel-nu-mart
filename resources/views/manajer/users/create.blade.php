@extends('layouts.app')
@section('title', 'Tambah Pengguna - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Tambah Pengguna</h3>
        </div>

        <!-- / alert -->
        @component('components.alert', ['type' => 'danger', 'message' => 'Semua form harus diisi!'])
        @endcomponent

        <!-- modal -->
        @include('manajer.users.partials.modal-select-product')

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                @include('manajer.users.partials.form-control')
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

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>

    <script>
        // Fungsi untuk menampilkan atau menyembunyikan input kode voucher
        document.addEventListener('DOMContentLoaded', function() {
            const radioRupiahBagiHasil = document.getElementById('radio_rupiah_bagi_hasil');
            const radioPersenBagiHasil = document.getElementById('radio_persen_bagi_hasil');
            const inputRupiahBagiHasil = document.getElementById('input_rupiah_bagi_hasil');
            const inputPersenBagiHasil = document.getElementById('input_persen_bagi_hasil');
            const fieldRupiahBagiHasil = document.getElementById('field_rupiah_bagi_hasil');
            const fieldPersenBagiHasil = document.getElementById('field_persen_bagi_hasil');


            // Event listener ketika radio button berubah
            radioRupiahBagiHasil.addEventListener('change', function() {
                if (this.checked) {
                    inputRupiahBagiHasil.classList.remove('d-none'); // hapuskan d-none untuk menampilkan
                    inputPersenBagiHasil.classList.add('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldPersenBagiHasil.value = ''; // Reset (kosongkan) input persen diskon
                }
            });

            radioPersenBagiHasil.addEventListener('change', function() {
                if (this.checked) {
                    inputRupiahBagiHasil.classList.add('d-none'); // Tambahkan d-none untuk menampilkan
                    inputPersenBagiHasil.classList.remove('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldRupiahBagiHasil.value = ''; // Reset (kosongkan) input rupiah disko
                }
            });
        });
    </script>

    <!-- / datepicker -->
    <script>
        $(document).ready(function() {
            $(".js-example-templating").select2({
                templateResult: formatState,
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
        });
    </script>

    <!-- / datatables -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/fixedColumns.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.select.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/select.datatables.js"></script>

    <script>
        $(document).ready(function() {
            // Fungsi untuk mengosongkan tabel dan menyembunyikannya
            function clearAndHideTable() {
                $('#selectedProductTable tbody').empty();
                $('#selectedProductTableContainer').addClass('d-none');
            }
            // Event listener untuk radio buttons
            $('input[name="aplikasi_diskon"]').on('change', function() {
                if ($(this).val() === 'semua_produk') {
                    clearAndHideTable(); // Kosongkan tabel jika "Semua Produk" dipilih
                }
            });


            $('#role').on('select2:select', function(e) {
                var selectedRole = e.params.data.id;

                if (selectedRole === 'Investor') {
                    $('#radioOption').removeClass('d-none');
                    $('#bagi_hasil').removeClass('d-none')
                } else {
                    $('#radioOption').addClass('d-none');
                    $('#bagi_hasil').addClass('d-none')
                    clearAndHideTable()
                    // Centang "Semua Produk" tanpa memicu event
                    $('#semua_produk').prop('checked', true).trigger('change', [true]);
                }
            });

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

            // Tombol Simpan diklik
            $('#btn_simpan_pilih_produk').on('click', function() {
                // Kosongkan table sebelumnya
                $('#selectedProductTable tbody').empty();

                // Loop semua checkbox yang dicentang di modal
                $('#pembelianSupplier tbody tr').each(function() {
                    if ($(this).find('.row-checkbox').is(':checked')) {
                        // Ambil data produk dari baris yang dicentang
                        var productName = $(this).find('span').text(); // Nama produk
                        var productImage = $(this).find('img').attr('src'); // Gambar produk

                        // Tambahkan data ke tabel di luar modal
                        var newRow = `
                        <tr>
                            <td>
                                <div class="d-flex justify-content-start align-items-center text-nowrap">
                                    <div class="avatar-wrapper">
                                        <div class="avatar avatar-sm me-3"><img src="${productImage}" alt="${productName}" class="rounded-2"></div>
                                    </div>
                                    <div>
                                        <h6 class="text-heading mb-0">${productName}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="#!" class="text-secondary delete-row">delete</a>
                            </td>
                        </tr>`;
                        $('#selectedProductTable tbody').append(newRow);
                    }
                });

                // Event listener untuk menghapus baris yang dipilih
                $('#selectedProductTable').on('click', '.delete-row', function(e) {
                    e.preventDefault();
                    $(this).closest('tr').remove(); // Hapus baris dari tabel
                });

                // Tampilkan table yang sebelumnya tersembunyi
                $('#selectedProductTableContainer').removeClass('d-none');

                toggleTableVisibility();
                // Event listener untuk menghapus baris yang dipilih
                $('#selectedProductTable').on('click', '.delete-row', function(e) {
                    e.preventDefault();
                    $(this).closest('tr').remove(); // Hapus baris dari tabel

                    // Periksa apakah tabel kosong setelah menghapus baris
                    toggleTableVisibility();
                });

            });

            function toggleTableVisibility() {
                var rowCount = $('#selectedProductTable tbody tr').length;

                if (rowCount === 0) {
                    $('#selectedProductTableContainer').addClass('d-none'); // Sembunyikan jika kosong

                } else {
                    $('#selectedProductTableContainer').removeClass('d-none'); // Tampilkan jika ada data
                }
            }

        });
    </script>

    <script>
        // Batasi input persentase
        document.getElementById('field_persen_bagi_hasil').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, ''); // Menghapus karakter non-digit
            if (this.value > 99) {
                this.value = 99; // Maksimal 2 digit
            }
        });
    </script>
@endpush
