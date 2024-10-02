@extends('layouts.app')

@section('title', 'Produk - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Produk</h3>

            <a href="{{ route('products.create') }}"
                class="btn btn-primary-custom d-flex justify-content-center align-items-center fw-bold">
                <i data-feather="plus" class="me-2"></i>
                Tambah Produk
            </a>

        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-4">
                            <select id="collection-filter" class="form-select">
                                <option value="">Semua Koleksi</option>
                                @foreach ($collections as $collection)
                                    <option value="{{ $collection->name }}">{{ $collection->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select id="supplier-filter" class="form-select">
                                <option value="">Semua Pemasok</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->name }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
                <!-- filter -->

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

                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $product->imgProduct }}"
                                            alt="gambar produk" class="rounded-circle" width="35px">
                                        <span>{{ $product->name }}</span>
                                    </td>
                                    <td><span>{{ $product->collection }}</span></td>
                                    <td>
                                        <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $product->imgProfile }}"
                                            alt="foto profil pemasok" class="rounded-circle" width="35px">
                                        <span>{{ $product->supplier }}</span>
                                    </td>
                                    <td><span>{{ $product->price }}</span></td>
                                    <td><span>{{ $product->stock }}</span></td>
                                    <td>
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-secondary">
                                            <span><i data-feather="eye"></i></span></a>
                                        <a href="{{ route('products.edit', $product->slug) }}"
                                            class="text-secondary"><span><i data-feather="edit-2"></i></span></a>
                                        <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                                data-feather="trash-2"></i></span>

                                    </td>
                                    {{-- modal --}}
                                    @include('admin-gudang.product.partials.modal-confirmation')


                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <p class="text-center">Tidak ada data</p>
                                    </td>
                                </tr>
                            @endforelse


                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- / table product -->

    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.css" />
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>

    <script>
        let table = new DataTable('#myTable');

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
    </script>
@endpush
