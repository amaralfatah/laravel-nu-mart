@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Daftar Artikel</h3>
            <a href="{{ route('articles.create') }}"
                class="btn btn-primary-custom d-flex btn-sm justify-content-center align-items-center fw-bold">
                <i data-feather="plus" class="me-2"></i>
                Tambah Artikel
            </a>
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">

                <div>
                    <!-- alert -->
                    @component('components.alert', ['type' => 'success', 'message' => 'Mainnya hebat!'])
                    @endcomponent

                    <!-- modal -->
                    @component('components.confirmation-modal', [
                        'message' => 'Apakah yakin menghapus artikel ini?',
                        'modalId' => 'confirmationModal',
                        'title' => 'Konfirmasi Hapus Artikel',
                    ])
                    @endcomponent
                    @include('admin-gudang.stock-report.partials.modal-add-form-control')
                </div>

                <!-- / table supplies -->
                <div class="table-responsive">
                    <table class="table-striped table" id="articleTable">
                        <thead>
                            <tr>
                                <th>Judul Artikel</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <!-- artikel -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">
                                                {{ Str::limit('Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem...', 50) }}
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Teknologi</td>
                                <td>{{ Str::limit('Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem Lorem ipsum dolor sit amet consectetur....', 30) }}
                                </td>
                                <td>
                                    <a href="{{ route('articles.show', 1) }}" class="text-secondary fw-bold me-3">
                                        <i data-feather="eye" class="me-2"></i>
                                    </a>
                                    <a href="{{ route('articles.edit', 1) }}" class="text-secondary fw-bold me-3">
                                        <i data-feather="edit-2" class="me-2"></i>
                                    </a>
                                    <a href="{{ route('articles.destroy', 1) }}" class="text-secondary fw-bold"
                                        data-bs-toggle="modal" data-bs-target="#confirmationModal">
                                        <i data-feather="trash-2" class="me-2"></i>
                                    </a>
                                </td>
                            </tr>
                            <!-- artikel -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">
                                                {{ Str::limit('Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem...', 50) }}
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Teknologi</td>
                                <td>{{ Str::limit('Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem Lorem ipsum dolor sit amet consectetur....', 30) }}
                                </td>
                                <td>
                                    <a href="{{ route('articles.show', 1) }}" class="text-secondary fw-bold me-3">
                                        <i data-feather="eye" class="me-2"></i>
                                    </a>
                                    <a href="{{ route('articles.edit', 1) }}" class="text-secondary fw-bold me-3">
                                        <i data-feather="edit-2" class="me-2"></i>
                                    </a>
                                    <a href="{{ route('articles.destroy', 1) }}" class="text-secondary fw-bold"
                                        data-bs-toggle="modal" data-bs-target="#confirmationModal">
                                        <i data-feather="trash-2" class="me-2"></i>
                                    </a>
                                </td>
                            </tr>
                            <!-- artikel -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">
                                                {{ Str::limit('Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem...', 50) }}
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Teknologi</td>
                                <td>{{ Str::limit('Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem Lorem ipsum dolor sit amet consectetur....', 30) }}
                                </td>
                                <td>
                                    <a href="{{ route('articles.show', 1) }}" class="text-secondary fw-bold me-3">
                                        <i data-feather="eye" class="me-2"></i>
                                    </a>
                                    <a href="{{ route('articles.edit', 1) }}" class="text-secondary fw-bold me-3">
                                        <i data-feather="edit-2" class="me-2"></i>
                                    </a>
                                    <a href="{{ route('articles.destroy', 1) }}" class="text-secondary fw-bold"
                                        data-bs-toggle="modal" data-bs-target="#confirmationModal">
                                        <i data-feather="trash-2" class="me-2"></i>
                                    </a>
                                </td>
                            </tr>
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
@endpush

@push('scripts')
    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#articleTable').DataTable();
        });
    </script>
@endpush
