@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Perubahan Stok</h3>
            <button class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold"
                data-bs-toggle="modal" data-bs-target="#modalFormLaporanStok">
                <i data-feather="plus" class="me-2"></i>
                Tambah Penyesuain Stok
            </button>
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
                        'message' => 'Apakah yakin menghapus perubahan stok ini?',
                        'modalId' => 'confirmationModal',
                        'title' => 'Konfirmasi Hapus Perubahan Stok',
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
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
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
                                <td>Expired</td>
                                <td><span class="badge bg-label-info">Digudang</span></td>
                                <td>10 Oktober 2024</td>
                                <td>
                                    <a href="#!" class="text-secondary" data-bs-toggle="modal"
                                        data-bs-target="#modalFormLaporanStok"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <a href="#!" data-bs-toggle="modal" data-bs-target="#confirmationModal"
                                        class="text-secondary"><i data-feather="trash-2"></i></a>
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
                                <td>Rusak</td>
                                <td><span class="badge bg-label-success">Dikembalikan</span></td>
                                <td>12 Oktober 2024</td>
                                <td>
                                    <a href="#!" class="text-secondary" data-bs-toggle="modal"
                                        data-bs-target="#modalFormLaporanStok"><span><i data-feather="edit-2"></i></span>
                                        <a href="#!" data-bs-toggle="modal" data-bs-target="#confirmationModal"
                                            class="text-secondary pe-auto"><i data-feather="trash-2"></i></a>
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
                                <td>Expired</td>
                                <td><span class="badge bg-label-info">Digudang</span></td>
                                <td>9 September 2024</td>
                                <td>
                                    <a href="#!" class="text-secondary pe-auto" data-bs-toggle="modal"
                                        data-bs-target="#modalFormLaporanStok"><span><i data-feather="edit-2"></i></span>

                                        <a href="#!" data-bs-toggle="modal" data-bs-target="#confirmationModal"
                                            class="text-secondary"><i data-feather="trash-2"></i></span>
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


    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>
    <script>
        $(document).ready(function() {

            $(".js-example-templating").select2({
                templateResult: formatState,
                dropdownParent: $('#modalFormLaporanStok'),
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

    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable();
        });
    </script>
@endpush
