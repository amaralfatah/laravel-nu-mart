@extends('layouts.app')
@section('title', 'Daftar Pesanan Masuk - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Pesanan Masuk</h3>
        </div>

        <!-- / table product -->
        <div class="col-xl-12">
            <div class="nav-align-top nav-tabs-shadow mb-6">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#nav-all-order" aria-controls="nav-all-order" aria-selected="true">Semua
                            Pesanan</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-waiting-for-confirmation" aria-controls="navs-waiting-for-confirmation"
                            aria-selected="false">Menunngu Konfirmasi</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-in-the-process" aria-controls="navs-in-the-process"
                            aria-selected="false">Diproses</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-sent" aria-controls="navs-sent" aria-selected="false">Dikirim</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-finish" aria-controls="navs-finish" aria-selected="false">Selesai</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-return" aria-controls="navs-return"
                            aria-selected="false">Dikembalikan</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-cancel" aria-controls="navs-cancel"
                            aria-selected="false">Dibatalkan</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- Tab Semua Order -->
                    <div class="tab-pane fade show active" id="nav-all-order" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-all-order')
                    </div>

                    <!-- Tab Menunggu Konfirmasi Order -->
                    <div class="tab-pane fade" id="navs-waiting-for-confirmation" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-waiting-confirmation-order')
                    </div>

                    <!-- Tab Diproses Order -->
                    <div class="tab-pane fade" id="navs-in-the-process" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-process-order')
                    </div>

                    <!-- Tab Dikirim Order -->
                    <div class="tab-pane fade" id="navs-sent" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-sent-order')
                    </div>

                    <!-- Tab Selesai Order -->
                    <div class="tab-pane fade" id="navs-finish" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-finish-order')
                    </div>

                    <!-- Tab Dibatalkan Order -->
                    <div class="tab-pane fade" id="navs-cancel" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-cancel-order')
                    </div>

                    <!-- Tab Dikembalikan Order -->
                    <div class="tab-pane fade" id="navs-return" role="tabpanel">
                        @include('admin-gudang.orders.partials.tab-return-order')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- modals -->
    @include('admin-gudang.orders.partials.modal-confirmation-order')
    @include('admin-gudang.orders.partials.modal-confirmation-return-order')

    <!-- component confirmation sent -->
    @component('components.confirmation-modal', [
        'modalId' => 'confirmationSent',
        'title' => 'Konfirmasi Pengiriman',
        'message' => 'Apakah anda yakin ingin mengirim pesanan ini?',
    ])
    @endcomponent
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.css" />
@endpush

@push('scripts')
    <!-- Script DataTable dan Filter -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Periksa apakah DataTable sudah diinisialisasi sebelumnya
            if (!$.fn.DataTable.isDataTable('#allOrder')) {
                var allOrder = $('#allOrder').DataTable();
            }

            if (!$.fn.DataTable.isDataTable('#waitConfirmationOrder')) {
                var waitConfirmationOrder = $('#waitConfirmationOrder').DataTable();
            }

            if (!$.fn.DataTable.isDataTable('#proccesOrder')) {
                var proccesOrder = $('#proccesOrder').DataTable();
            }

            if (!$.fn.DataTable.isDataTable('#sentOrder')) {
                var sentOrder = $('#sentOrder').DataTable();
            }

            if (!$.fn.DataTable.isDataTable('#finishOrder')) {
                var finishOrder = $('#finishOrder').DataTable();
            }

            if (!$.fn.DataTable.isDataTable('#returnOrder')) {
                var returnOrder = $('#returnOrder').DataTable();
            }

            if (!$.fn.DataTable.isDataTable('#cancelOrder')) {
                var cancelOrder = $('#cancelOrder').DataTable();
            }

            // Saat tab berubah, sesuaikan tampilan kolom DataTable
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach((el) => {
                el.addEventListener('shown.bs.tab', () => {
                    DataTable.tables({
                        visible: true,
                        api: true
                    }).columns.adjust();
                });
            });
        });
    </script>
@endpush
