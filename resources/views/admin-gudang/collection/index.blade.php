@extends('layouts.app')

@section('title', 'Koleksi - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Koleksi</h3>

            @if (Request::is('admin*'))
                <button class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold"
                    data-bs-toggle="modal" data-bs-target="#addModal">
                    <i data-feather="plus" class="me-2"></i>
                    Tambah Koleksi
                </button>
            @endif
        </div>

        @if (session('success'))
            <div class="mt-4">
                @component('components.alert', [
                    'type' => 'success',
                    'message' => session('success'),
                ])
                @endcomponent
            </div>
        @endif
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                @include('components.alert', [
                    'type' => 'danger',
                    'message' => $error,
                ])
            @endforeach
        @endif
        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body mt-3">
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Koleksi</th>
                                <th>Slug</th>
                                <th>Produk</th>
                                @if (Auth::user()->role == 'admingudang')
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($collections as $dataItem)
                                <tr>
                                    <td>
                                        <img src="{{ asset('sneat') }}/assets/img/avatars/{{ $dataItem->icon }}"
                                            alt="gambar produk" class="rounded-circle" width="35px">
                                        <span>{{ $dataItem->nama }}</span>
                                    </td>
                                    <td><span>{{ $dataItem->slug }}</span></td>
                                    <td><span>{{ $dataItem->product->count() }} Produk</span></td>
                                    @if (Auth::user()->role == 'admingudang')
                                        <td>
                                            <a href="#" style="color: inherit">
                                                <span data-bs-toggle="modal" data-bs-target="#modalEdit{{ $dataItem->id }}">
                                                    <i data-feather="edit-2"></i>
                                                </span>
                                            </a>
                                            <a href="#" style="color: inherit">
                                                <span data-bs-toggle="modal" data-bs-target="#basicModal">
                                                    <i data-feather="trash-2"></i>
                                                </span>
                                            </a>
                                        </td>
                                    @endif
                                    {{-- modal edit --}}
                                    @include('admin-gudang.collection.partials.modal-edit-form-control')
                                    @component('components.confirmation-modal', [
                                        'modalId' => 'basicModal',
                                        'title' => 'Konfirmasi Hapus Koleksi',
                                        'message' => 'Apakah anda yakin ingin menghapus koleksi ini?',
                                        'url' => route('admingudang.koleksi.delete', ['id' => $dataItem->id]),
                                    ])
                                    @endcomponent
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- / table product -->

    </div>
    <!-- modal tambah -->
    @include('admin-gudang.collection.partials.modal-add-form-control')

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

        function generateSlug() {
            const input = document.getElementById('nama').value;
            const slug = input
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .substring(0, 20);
            document.getElementById('slug').value = slug;

        }

        function generateSlugTambah() {
            const input = document.getElementById('nama_').value;
            const slug = input
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .substring(0, 20);
            document.getElementById('slug_').value = slug;
        }
    </script>
@endpush
