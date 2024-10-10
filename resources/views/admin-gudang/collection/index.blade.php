@extends('layouts.app')

@section('title', 'Koleksi - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Koleksi</h3>

            @if (Request::is('admin*'))
                <span class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold"
                    data-bs-toggle="modal" data-bs-target="#modalEdit">
                    <i data-feather="plus" class="me-2"></i>
                    Tambah Koleksi
                </span>
            @endif

        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Koleksi</th>
                                <th>Slug</th>
                                <th>Produk</th>
                                @if (Request::is('admin*'))
                                    <th></th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">

                            @forelse ($collections as $collection)
                                <tr>
                                    <td>
                                        <img src="{{ asset('sneat') }}/assets/img/{{ $collection['image'] }}"
                                            alt="gambar produk" class="rounded-circle" width="35px">
                                        <span>{{ $collection['name'] }}</span>
                                    </td>
                                    <td><span>{{ $collection['slug'] }}</span></td>
                                    <td><span>{{ $collection['total_product'] }}</span></td>

                                    @if (Request::is('admin*'))
                                        <td>
                                            <span data-bs-toggle="modal" data-bs-target="#modalEdit"><i
                                                    data-feather="edit-2"></i></span>
                                            <span data-bs-toggle="modal" data-bs-target="#basicModal"><i
                                                    data-feather="trash-2"></i></span>
                                        </td>
                                    @endif
                                    {{-- modal --}}
                                    @include('admin-gudang.collection.partials.modal-edit-form-control')
                                    @include('admin-gudang.collection.partials.modal-add-form-control')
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
    <!-- modal -->
    @component('components.confirmation-modal', [
        'modalId' => 'basicModal',
        'title' => 'Konfirmasi Hapus Koleksi',
        'message' => 'Apakah anda yakin ingin menghapus koleksi ini?',
    ])
    @endcomponent
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">
@endpush

@push('scripts')
    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        // Inisialisasi DataTable
        var table = $('#myTable').DataTable({
            theme: 'bootstrap-5',
        });
    </script>
@endpush
