@extends('layouts.app')
@section('title', 'Daftar Pesanan Masuk - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Pesanan Masuk</h3>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <!-- / table product -->
        <div class="col-xl-12">
            <div class="nav-align-top nav-tabs-shadow mb-6">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#nav-all-order" type="button"
                            role="tab" aria-controls="nav-all-order" aria-selected="true">Semua
                            Pesanan</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#navs-waiting-for-confirmation"
                            type="button" role="tab" aria-controls="navs-waiting-for-confirmation"
                            aria-selected="false">Menunngu Konfirmasi</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#navs-in-the-process" type="button"
                            role="tab" aria-controls="navs-in-the-process" aria-selected="false">Dikemas</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#navs-sent" type="button"
                            role="tab" aria-controls="navs-sent" aria-selected="false">Dikirim</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#navs-finish" type="button"
                            role="tab" aria-controls="navs-finish" aria-selected="false">Selesai</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#navs-return" type="button"
                            role="tab" aria-controls="navs-return" aria-selected="false">Dikembalikan</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#navs-cancel" type="button"
                            role="tab" aria-controls="navs-cancel" aria-selected="false">Dibatalkan</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- Tab Semua Order -->
                    <div class="tab-pane fade show active" id="nav-all-order" role="tabpanel">
                        @include('kasir.orders.partials.tab-all-order')
                    </div>

                    <!-- Tab Menunggu Konfirmasi Order -->
                    <div class="tab-pane fade" id="navs-waiting-for-confirmation" role="tabpanel">
                        @include('kasir.orders.partials.tab-waiting-confirmation-order')
                    </div>

                    <!-- Tab Diproses Order -->
                    <div class="tab-pane fade" id="navs-in-the-process" role="tabpanel">
                        @include('kasir.orders.partials.tab-process-order')
                    </div>

                    <!-- Tab Dikirim Order -->
                    <div class="tab-pane fade" id="navs-sent" role="tabpanel">
                        @include('kasir.orders.partials.tab-sent-order')
                    </div>

                    <!-- Tab Selesai Order -->
                    <div class="tab-pane fade" id="navs-finish" role="tabpanel">
                        @include('kasir.orders.partials.tab-finish-order')
                    </div>

                    <!-- Tab Dibatalkan Order -->
                    <div class="tab-pane fade" id="navs-cancel" role="tabpanel">
                        @include('kasir.orders.partials.tab-cancel-order')
                    </div>

                    <!-- Tab Dikembalikan Order -->
                    <div class="tab-pane fade" id="navs-return" role="tabpanel">
                        @include('kasir.orders.partials.tab-return-order')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- modals -->
    @include('kasir.orders.partials.modal-confirmation-order')
    @include('kasir.orders.partials.modal-confirmation-return-order')

    <!-- component confirmation sent -->
    @component('components.confirmation-modal', [
        'modalId' => 'confirmationSent',
        'title' => 'Konfirmasi Pengiriman',
        'message' => 'Apakah anda yakin ingin mengirim pesanan ini?',
        'url' => '',
    ])
    @endcomponent
@endsection

@push('styles')
    <link href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.css" rel="stylesheet">
@endpush

@push('scripts')
    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.js"></script>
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
