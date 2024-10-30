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
                                @php
                                    $products = \App\Models\Admingudang\ProdukModel::showData();
                                @endphp
                                @foreach ($products as $productsItem)
                                    <option value="{{ $productsItem->id }}"
                                        data-image="{{ asset('fotoproduk') }}/{{ $productsItem->fotoProduk->value('nama') }}">
                                        {{ $productsItem->nama }}</option>
                                @endforeach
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
                                <th>Variasi 1</th>
                                <th>Variasi 2</th>
                                <th>Kuantitas</th>
                                <th>Harga</th>
                                <th>Total Harga</th>
                                <th>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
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
                                    <input type="text" name="uang_diterima" class="form-control rupiah-input w-px-150">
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
                        <button class="btn btn-outline-secondary">Batal</button>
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
    @include('kasir.cashier.partials.modal-discount')
    @include('kasir.cashier.partials.modal-succes-payment')
    @include('kasir.cashier.partials.modal-select-payment-method')
    @include('kasir.cashier.partials.modal-payment')
@endsection

@push('styles')
    <!-- / datatables -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/fixedColumns.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/select.datatables.css">

    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">
@endpush

@push('scripts')
    <!-- / datatables -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/fixedColumns.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.select.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/select.datatables.js"></script>

    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>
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
                // fixedColumns: {
                //     start: 2
                // },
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
                    theme: 'bootstrap-5',
                    closeOnSelect: false,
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
                    var id_produk = e.params.data.id;
                    var data = e.params.data;
                    var image = $(data.element).data('image');
                    var produk_fetch = fetch(
                            `{{ url('kasir/management-pesanan/pos/api/produk/` + id_produk + `') }}`
                        )
                        .then((response) => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then((data) => {
                            console.log('Data Produk:',
                                data); // Log data produk untuk debugging

                            // Buat opsi variasi
                            let variasiOptions =
                                '<select class="form-select" id="variasi-select"><option selected disabled>Pilih variasi</option>';

                            // Iterasi melalui setiap variasi
                            data.variasi.forEach((variasi) => {
                                variasiOptions += '<option value="' + variasi.id +
                                    '" data-sub-variasi=\'' + JSON.stringify(variasi
                                        .sub_variasi) + '\'>' + variasi.nama +
                                    '</option>';
                            });

                            variasiOptions += '</select>';

                            // Variabel untuk menampung sub-variasi select
                            let subVariasiSelect =
                                '<select class="form-select mt-2" id="sub-variasi-select"><option selected disabled>Pilih sub-variasi</option></select>';

                            // Menambahkan baris baru ke DataTable
                            var rowNode = table.row.add([
                                '<input type="checkbox" />', // Kolom checkbox
                                '<div class="d-flex justify-content-start align-items-center text-nowrap">' +
                                '<div class="avatar-wrapper">' +
                                '<div class="avatar avatar-sm me-3"><img src="' +
                                image + '" class="rounded-2" width="35px"></div>' +
                                '</div>' +
                                '<div class="d-flex flex-column">' +
                                '<h6 class="text-heading mb-0">' + data.nama + '</h6>' +
                                '</div>' +
                                '</div>',
                                data.nama, // Nama produk
                                variasiOptions, // Select variasi
                                subVariasiSelect, // Select sub-variasi
                                '<input type="number" name="qty" value="1" class="form-control" min="1">', // Kuantitas
                                '-', // Harga (dummy)
                                '-', // Total Harga (dummy)
                                '<a href="#!" class="text-decoration-none link-secondary delete-row"><i data-feather="trash-2"></i></a>' // Tombol hapus
                            ]).draw(false).node();

                            // Gantikan ikon dengan Feather icons
                            feather.replace();

                            // Event listener untuk menghapus baris
                            $(rowNode).find('.delete-row').on('click', function(e) {
                                e.preventDefault();
                                // Hapus baris dari DataTable
                                table.row($(this).parents('tr')).remove().draw();
                            });

                            // Event listener untuk variasi select
                            $(rowNode).find('#variasi-select').on('change', function() {
                                let selectedOption = $(this).find('option:selected');
                                let subVariasi = selectedOption.data('sub-variasi');
                                let subVariasiSelect = $(rowNode).find(
                                    '#sub-variasi-select');

                                // Kosongkan sub-variasi select
                                subVariasiSelect.empty().append(
                                    '<option selected disabled>Pilih sub-variasi</option>'
                                );

                                if (Array.isArray(subVariasi)) {
                                    subVariasi.forEach((sub) => {
                                        subVariasiSelect.append(
                                            '<option value="' + sub.id +
                                            '" data-harga-jual="' + sub
                                            .harga_jual + '">' + sub.nama +
                                            '</option>');
                                    });
                                } else {
                                    console.warn(
                                        'SubVariasi tidak ditemukan atau bukan array untuk variasi:',
                                        selectedOption.text());
                                }
                            });

                            // Event listener untuk sub-variasi select
                            $(rowNode).find('#sub-variasi-select').on('change', function() {
                                let selectedOption = $(this).find('option:selected');
                                let hargaJual = selectedOption.data('harga-jual');

                                // Update harga di kolom harga
                                $(rowNode).find('td:eq(6)').html(parseFloat(
                                    hargaJual).toLocaleString('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR'
                                }));
                                // Hitung dan update total harga
                                updateTotalHarga(rowNode);
                            });

                            // Event listener untuk kuantitas input
                            $(rowNode).find('input[name="qty"]').on('input', function() {
                                updateTotalHarga(rowNode);
                            });

                            // Fungsi untuk memperbarui total harga
                            function updateTotalHarga(rowNode) {
                                let qty = $(rowNode).find('input[name="qty"]').val();
                                let hargaJual = $(rowNode).find(
                                    '#sub-variasi-select option:selected').data(
                                    'harga-jual') || 0; // Ambil harga dari sub-variasi
                                let totalHarga = hargaJual * qty;
                                $(rowNode).find('td:eq(7)').html(parseFloat(totalHarga)
                                    .toLocaleString('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR'
                                    }));
                            }
                        })
                        .catch((error) => {
                            console.error('There was a problem with the fetch operation:',
                                error);
                        });




                });
            });
        });
    </script>

    <!-- / pilih metode pembyaran -->
    <script>
        // JavaScript untuk membuat <tr> klik memilih radio button terkait
        document.querySelectorAll('.selectable-row').forEach(function(row) {
            row.addEventListener('click', function() {
                var radioButton = document.getElementById(this.getAttribute('data-method'));
                radioButton.checked = true;
            });
        });
    </script>

    <!-- / pilih discount -->
    <script>
        document.getElementById('potongan_harga').addEventListener('change', function() {
            var selectedValue = this.value;

            // Ambil elemen input
            var fixedDiscount = document.getElementById('fixed_discount');
            var percentageDiscount = document.getElementById('percentage_discount');
            var discountFixedInput = document.getElementById('discount_fixed');
            var discountPercentageInput = document.getElementById('discount_percentage');

            // Tampilkan input sesuai dengan pilihan
            if (selectedValue === 'rupiah') {
                fixedDiscount.classList.remove('d-none');
                percentageDiscount.classList.add('d-none');

                // Kosongkan input persentase
                discountPercentageInput.value = '';
            } else if (selectedValue === 'percent') {
                fixedDiscount.classList.add('d-none');
                percentageDiscount.classList.remove('d-none');

                // Kosongkan input rupiah
                discountFixedInput.value = '';
            }
        });

        // Batasi input persentase
        document.getElementById('discount_percentage').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, ''); // Menghapus karakter non-digit
            if (this.value > 99) {
                this.value = 99; // Maksimal 2 digit
            }
        });
    </script>
@endpush
