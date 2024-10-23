@extends('layouts.app')

@section('title', 'Produk - Nu Mart')
@section('produk-active', 'active')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Daftar Produk</h3>

            @if (Auth::user()->role == 'admingudang')
                <a href="{{ route('admingudang.produk.tambah') }}"
                    class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold">
                    <i data-feather="plus" class="me-2"></i>
                    Tambah Produk
                </a>
            @endif

        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                @if (session('success'))
                    @component('components.alert', [
                        'type' => 'success',
                        'message' => session('success'),
                    ])
                    @endcomponent
                @endif
                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-4">
                            <select id="collection-filter" class="form-select js-example-templating">
                                <option value="" selected>Semua Koleksi</option>
                                @php
                                    $koleksi = \App\Models\Admingudang\KoleksiModel::all();
                                @endphp
                                @foreach ($koleksi as $koleksiItem)
                                    <option value="{{ $koleksiItem->nama }}">{{ $koleksiItem->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select id="supplier-filter" class="form-select js-example-templating" name="supplier">
                                <option selected value=""> Semua Pemasok</option>
                                @php
                                    $supplier = \App\Models\User::where('role', 'supplier')->get();
                                @endphp
                                @foreach ($supplier as $supplierItem)
                                    <option value="{{ $supplierItem->name }}"
                                        data-image="{{ asset('sneat') }}/assets/img/avatars/{{ $supplierItem->profile_picture }}">
                                        {{ $supplierItem->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="reset-filters" class="btn btn-primary-custom">Reset Filter</button>
                        </div>
                    </div>
                </form>
                <!-- filter -->

                <!-- table product -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Koleksi</th>
                                <th>Pemasok</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($data as $dataItem)
                                @php
                                    $subVariasi = $dataItem->variasi->flatMap(function ($variasi) {
                                        return $variasi->subVariasi;
                                    });
                                    $minStok = $subVariasi->min('stok');
                                    $maxStok = $subVariasi->max('stok');
                                    $harga_jual = $subVariasi->min('harga_jual');
                                    $harga_beli = $subVariasi->min('harga_beli');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3">
                                                    <img src="{{ asset('fotoproduk') }}/{{ $dataItem->fotoProduk->value('nama') }}"
                                                        alt="product-Wooden Chair" class="rounded-2">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">{{ $dataItem->nama }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span>{{ isset($dataItem->koleksi->nama) ? $dataItem->koleksi->nama : 'Tidak Ada Koleksi' }}</span>
                                    </td>
                                    <td>
                                        <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $dataItem->user->profile_picture }}"
                                            alt="{{ $dataItem->user->profile_picture }}" class="rounded-circle"
                                            width="35px">
                                        <span>{{ $dataItem->user->name }}</span>
                                    </td>
                                    <td>
                                        <span>
                                            {{ \Illuminate\Support\Number::currency($harga_jual, 'IDR', 'id') }}
                                            -
                                            {{ \Illuminate\Support\Number::currency($harga_beli, 'IDR', 'id') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span>
                                            {{ $minStok }} - {{ $maxStok }}
                                        </span>
                                    </td>
                                    <td>
                                        @if (Auth::user()->role == 'admingudang')
                                            <a href="{{ route('admingudang.produk.show', ['id' => $dataItem->id]) }}"
                                                class="text-secondary me-2">
                                                <span><i data-feather="eye"></i></span></a>

                                            <a href="{{ route('admingudang.produk.edit', ['id' => $dataItem->id]) }}"
                                                class="text-secondary me-2">
                                                <span><i data-feather="edit-2"></i></span>
                                            </a>
                                            <a href="#!" data-bs-toggle="modal"
                                                data-bs-target="#konfirmasiModal{{ $dataItem->id }}"
                                                class="text-secondary">
                                                <i data-feather="trash-2"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <!-- Modal -->
                                @component('components.confirmation-modal', [
                                    'modalId' => 'konfirmasiModal' . $dataItem->id,
                                    'title' => 'Konfirmasi Hapus Produk',
                                    'message' => 'Apakah anda yakin ingin menghapus produk ini?',
                                    'url' => route('admingudang.produk.delete', ['id' => $dataItem->id]),
                                ])
                                @endcomponent
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- / table product -->

    </div>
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
    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        // Inisialisasi DataTable
        var table = $('#myTable').DataTable({
            theme: 'bootstrap-5',
        });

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
    </script>

    <!-- Select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>
    <!-- / select2 -->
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
