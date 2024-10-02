@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Perubahan Stok</h3>
            <button class="btn btn-primary-custom d-flex justify-content-center align-items-center fw-bold"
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
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Macbook M22 Pro</span>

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
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Macbook M22 Pro</span>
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
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/6.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Macbook M22 Pro</span>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.css" />

    <!-- / select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@push('scripts')
    <!-- / select2 -->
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
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable();
        });
    </script>
@endpush
