@extends('layouts.app')
@section('title', 'Kasir - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Kasir Penjualan</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <!-- / pilih product -->
                <div class="row mb-3">
                    <div class="d-flex justify-content-end align-items-center text-nowrap">
                        <div class="col-sm-8 col-md-6 me-2">
                            <select class="form-select js-example-templating" name="supplier">
                                <option disabled selected> cari...</option>
                                <option value="Reza Arab" data-image="{{ asset('sneat') }}/assets/img/elements/2.jpg">
                                    Macbook Pro Max 20</option>
                                <option value="Reza Arab" data-image="{{ asset('sneat') }}/assets/img/elements/3.jpg"> Sapu
                                    Lidi</option>
                            </select>
                        </div>
                        <!-- / scan -->
                        <div class="col-2">
                            <a href="#!"
                                class="btn btn-primary-custom d-flex justify-content-center align-items-center fw-bold">
                                <i data-feather="maximize" class="me-2"></i>
                            </a>
                        </div>
                    </div>
                </div>



                <!-- / table product -->
                <div class="table-responsive text-nowrap mb-4">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all" /></th>
                                <th>Produk</th>
                                <th>Koleksi</th>
                                <th>Variasi</th>
                                <th>Kuantitas</th>
                                <th>Harga</th>
                                <th>Total Harga</th>
                                <th>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <!-- product -->
                            {{-- <tr>
                                <td></td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Wooden Chair</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Elektronik</td>
                                <td>
                                    <select class="form-select js-example-templating" name="supplier">
                                        <option disabled selected> Pilih variasi</option>
                                        <option value="Reza Arab"> Merah</option>
                                        <option value="Dedy Corbuzer"> Biru</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="qty" value="1" class="form-control">
                                </td>
                                <td>Rp. 1.000.000</td>
                                <td>Rp. 1.000.000</td>
                                <td><a href="#!" class="text-decoration-none link-secondary"> <span><i
                                                data-feather="trash-2"></i></span></td>
                            </tr> --}}

                        </tbody>
                    </table>
                </div>

                <!-- / diskon -->
                <div class="row mb-3">
                    <div class="col-sm-10 col-md-8">
                        <button class="btn btn-primary-custom" data-bs-toggle="modal"
                            data-bs-target="#modalDiscount"><span><i data-feather="percent"></i></span> Diskon</button>
                    </div>
                </div>

                <hr>
                <!-- / total -->
                <div class="row mb-3">
                    <div class="col">
                        <div class="d-flex justify-content-end align-items-center">
                            <div class="">
                                <!-- / total harga barang -->
                                <div class="d-flex justify-content-start mb-2">
                                    <span class="w-px-200 text-heading">Total Harga (12 Barang)</span>
                                    <h6 class="mb-0">Rp 50.000</h6>
                                </div>

                                <!-- / total diskon-->
                                <div class="d-flex justify-content-start mb-2">
                                    <span class="w-px-200 text-heading">Total Diskon</span>
                                    <h6 class="mb-0">Rp 2000</h6>
                                </div>

                                <!-- / total belanja -->
                                <div class="d-flex justify-content-start fw-bold mb-4">
                                    <h6 class="w-px-200 mb-0">Total Belanja</h6>
                                    <h6 class="mb-0">Rp 49.000</h6>
                                </div>

                                <!-- / uang diterima -->
                                <div class="d-flex justify-content-start fw-bold mb-4">
                                    <h6 class="w-px-200 mb-0">Uang Diterima</h6>
                                    <input type="number" name="uang_diterima" class="form-control w-px-150">
                                </div>

                                <!-- / uang kembalian -->
                                <div class="d-flex justify-content-start fw-bold">
                                    <h6 class="w-px-200 mb-0">uang kembalian</h6>
                                    <h6 class="mb-0 ">Rp 49.000</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>


                <!-- / button -->
                <div class="row mb-3">
                    <div class="col d-flex justify-content-end gap-2">
                        <button class="btn btn-secondary">Batal</button>
                        <button class="btn btn-primary-custom" data-bs-toggle="modal"
                            data-bs-target="#modalSelectPayment">Metode
                            Lainnya</button>
                        <button class="btn btn-primary-custom" data-bs-toggle="modal"
                            data-bs-target="#modalSuccesPayment">Bayar</button>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- / modal -->
    @include('admin-gudang.cashier.partials.modal-discount')
    @include('admin-gudang.cashier.partials.modal-succes-payment')
    @include('admin-gudang.cashier.partials.modal-select-payment-method')
    @include('admin-gudang.cashier.partials.modal-payment')
@endsection

@push('styles')
    <!-- / datatables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/5.0.2/css/fixedColumns.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/select/2.1.0/css/select.dataTables.css">

    <!-- / select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@push('scripts')
    <!-- / datatables -->
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/5.0.2/js/dataTables.fixedColumns.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/dataTables.select.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/dataTables.select.js"></script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/select.dataTables.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable({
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
                info: false,
                ordering: false,
                paging: false,
                searching: false,
                paging: false,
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

            // select2
            $(document).ready(function() {
                // Inisialisasi Select2 dengan template custom
                $(".js-example-templating").select2({
                    templateResult: formatState,
                    theme: 'bootstrap-5'
                });

                // Fungsi untuk memformat tampilan dropdown Select2 dengan gambar
                function formatState(state) {
                    if (!state.id) {
                        return state.text;
                    }
                    var imageUrl = $(state.element).data('image');
                    if (imageUrl) {
                        var $state = $(
                            '<span><img src="' + imageUrl +
                            '" class="rounded-circle" width="30px" /> ' + state.text + '</span>'
                        );
                    } else {
                        var $state = $('<span>' + state.text + '</span>');
                    }
                    return $state;
                }

                // Inisialisasi DataTable
                var table = $('#myTable').DataTable();

                // Event listener ketika sebuah item dipilih dari dropdown Select2
                $('.js-example-templating').on('select2:select', function(e) {
                    var data = e.params.data;
                    var image = $(data.element).data(
                        'image'); // Ambil gambar dari atribut data-image

                    // Tambahkan baris baru ke tabel
                    var rowNode = table.row.add([
                        '<input type="checkbox" />', // Kolom checkbox
                        '<div class="d-flex justify-content-start align-items-center text-nowrap">' +
                        '<div class="avatar-wrapper">' +
                        '<div class="avatar avatar-sm me-3"><img src="' + image +
                        '" class="rounded-2" width="35px"></div>' +
                        '</div>' +
                        '<div class="d-flex flex-column">' +
                        '<h6 class="text-heading mb-0">' + data.text + '</h6>' +
                        '</div>' +
                        '</div>', // Kolom produk dengan gambar
                        'Kategori', // Dummy kategori (ubah sesuai kebutuhan)
                        '<select class="form-select"><option>Pilih variasi</option></select>', // Dropdown variasi
                        '<input type="number" name="qty" value="1" class="form-control">', // Kuantitas
                        'Rp. 1.000.000', // Harga (dummy)
                        'Rp. 1.000.000', // Total Harga (dummy)
                        '<a href="#!" class="text-decoration-none link-secondary delete-row"><i data-feather="trash-2"></i></a>' // Tombol hapus
                    ]).draw(false).node(); // Simpan baris node untuk manipulasi selanjutnya

                    // Update feather icons (icon dalam tabel)
                    feather.replace();

                    // Tambahkan event listener untuk tombol hapus
                    $(rowNode).find('.delete-row').on('click', function(e) {
                        e.preventDefault();
                        // Hapus baris dari DataTable
                        table.row($(this).parents('tr')).remove().draw();
                    });
                });
            });


        });
    </script>

    <!-- select method payment -->
    <script>
        // JavaScript untuk membuat <tr> klik memilih radio button terkait
        document.querySelectorAll('.selectable-row').forEach(function(row) {
            row.addEventListener('click', function() {
                var radioButton = document.getElementById(this.getAttribute('data-method'));
                radioButton.checked = true;
            });
        });
    </script>
@endpush
