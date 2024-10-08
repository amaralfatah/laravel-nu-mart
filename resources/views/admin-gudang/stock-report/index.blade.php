@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Laporan Stok</h3>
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
                        'message' => 'Apakah yakin menghapus laporan stok ini?',
                        'modalId' => 'confirmationModal',
                        'title' => 'Konfirmasi Hapus Laporan Stok',
                    ])
                    @endcomponent
                    @include('admin-gudang.stock-report.partials.modal-add-form-control')
                </div>

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Koleksi</th>
                                <th>Pemasok</th>
                                <th>Stok Minimal</th>
                                <th>Stok Terkini</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <!-- product -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M1</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Makanan</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ipin</span>
                                </td>
                                <td>10</td>
                                <td>63</td>
                                <td>
                                    <a href="{{ route('stock-report.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                </td>
                            </tr>

                            <!-- product -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M1</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Elektronik</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Upin</span>
                                </td>
                                <td>10</td>
                                <td>42</td>
                                <td>
                                    <a href="{{ route('stock-report.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                </td>
                            </tr>

                            <!-- product -->
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3"><img
                                                    src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                    alt="product-Wooden Chair" class="rounded-2"></div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M2</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Elektronik</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/7.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ronaldo</span>
                                </td>
                                <td>10</td>
                                <td>22</td>

                                <td>
                                    <a href="{{ route('stock-report.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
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
            var table = $('#myTable').DataTable();
        });
    </script>
@endpush
