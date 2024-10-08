@extends('layouts.app')
@section('title', 'Pengaturan Diskon - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between mb-3">
            <h3 class="fw-bold fs-1 text-black">Pengaturan Diskon</h3>
            <a href="#!" data-bs-toggle="modal" data-bs-target="#modalAddDiscount"
                class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold">
                <i data-feather="plus" class="me-2"></i>
                Tambah Diskon
            </a>
        </div>

        <div class="row">
            <div class="card">
                <div class="card-body">
                    <!-- / table product -->
                    <div class="col-xl-12">
                        <div class="mt-4">
                            <!-- / alert -->
                            @component('components.alert', ['type' => 'success', 'message' => 'Nice Guyssss!'])
                            @endcomponent

                            <!-- / confirmation akhiri -->
                            @component('components.confirmation-modal', [
                                'modalId' => 'confirmationModal',
                                'title' => 'Konfirmasi',
                                'message' => 'Apakah anda yakin ingin Mengakhiri ini?',
                            ])
                            @endcomponent

                        </div>
                        <div class="nav-align-top nav-tabs-shadow mb-3">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#nav-all-discount" aria-controls="nav-all-discount"
                                        aria-selected="true">Semua
                                        Kupon</button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-discount-active" aria-controls="navs-discount-active"
                                        aria-selected="false">Aktif</button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-discount-non-active" aria-controls="navs-discount-non-active"
                                        aria-selected="false">Tidak Aktif</button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                        data-bs-target="#navs-discount-comingsoon" aria-controls="navs-discount-comingsoon"
                                        aria-selected="false">Mendatang</button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <!-- Tab Semua Order -->
                                <div class="tab-pane fade show active" id="nav-all-discount" role="tabpanel">
                                    @include('admin-gudang.discounts.partials.tab-all-discount')
                                </div>

                                <!-- Tab Menunggu Konfirmasi Order -->
                                <div class="tab-pane fade" id="navs-discount-active" role="tabpanel">
                                    @include('admin-gudang.discounts.partials.tab-active-discount')
                                </div>

                                <!-- Tab Diproses Order -->
                                <div class="tab-pane fade" id="navs-discount-non-active" role="tabpanel">
                                    @include('admin-gudang.discounts.partials.tab-non-active-discount')
                                </div>

                                <!-- Tab Dikirim Order -->
                                <div class="tab-pane fade" id="navs-discount-comingsoon" role="tabpanel">
                                    @include('admin-gudang.discounts.partials.tab-coming-soon-discount')
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal -->
    @include('admin-gudang.discounts.partials.modal-add-discount')
    @include('admin-gudang.discounts.partials.modal-detail')
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.css">
@endpush

@push('scripts')
    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatable.js"></script>
    <script>
        $(document).ready(function() {
            // Periksa apakah DataTable sudah diinisialisasi sebelumnya
            if (!$.fn.DataTable.isDataTable('#allDiscount')) {
                var allOrder = $('#allDiscount').DataTable();
            }
            if (!$.fn.DataTable.isDataTable('#activeDiscount')) {
                var allOrder = $('#activeDiscount').DataTable();
            }
            if (!$.fn.DataTable.isDataTable('#nonActiveDiscount')) {
                var allOrder = $('#nonActiveDiscount').DataTable();
            }
            if (!$.fn.DataTable.isDataTable('#comingSoonDiscount')) {
                var allOrder = $('#comingSoonDiscount').DataTable();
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
