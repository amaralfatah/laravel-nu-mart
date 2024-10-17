@extends('layouts.app')
@section('title', 'Product Pemasok - Nu Mart')

@section('content')
    <!-- / Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- / table produk terlaris -->
        <h3 class="fw-bold fs-1 text-black">Produk</h3>

        <div class="card mt-5">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <!-- filter -->
                    <form class="dt_adv_search">
                        <div class="d-flex gap-2">
                            <div class="col-md-3">
                                <select id="collection-filter" class="form-select js-example-templating">
                                    <option selected value=""> Semua Koleksi</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Peralatan Rumah">Peralatan Rumah</option>
                                    <option value="Otomotif"> Otomotif</option>

                                </select>
                            </div>
                        </div>
                    </form>
                    <table class="table-striped table" id="produkSupplier">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Koleksi</th>
                                <th>Harga Jual</th>
                                <th>Stok</th>
                                <th>Terjual</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @php
                                $no = 1;

                            @endphp
                            @foreach ($bestSellings as $bestSelling)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('sneat') }}/assets/img/avatars/{{ $bestSelling->imgProduct }}"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">{{ $bestSelling->nameProduct }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $bestSelling->collection }}
                                    </td>
                                    <td>
                                        Rp 500.000
                                    </td>
                                    <td>100</td>
                                    <td>{{ $bestSelling->sold }}</td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- / table produk terlaris -->

    </div>
    <!-- / Content -->
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">

    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#produkSupplier').DataTable();
            // select2
            $(".js-example-templating").select2({
                templateResult: formatState, // Format dropdown
                templateSelection: formatSelection, // Format opsi yang terpilih
                theme: 'bootstrap-5'
            });

            // Event listener untuk filter berdasarkan supplier
            $('#collection-filter').on('change', function() {
                var collection = $(this).val();

                if (collection) {
                    table.column(2).search(collection).draw();
                } else {
                    table.column(2).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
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
        });
    </script>
@endpush
