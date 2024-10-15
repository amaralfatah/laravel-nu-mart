@extends('user.layouts.app')
@section('title', 'Transaction')

@push('styles')
    <style>
    </style>
@endpush

@section('content')

    <x-user-header-back-title title="Detail Pesanan" backUrl="{{ route('user.transactions') }}" />
    <div class="page-content-wrapper">
        <div class="container bg-white p-3 mb-5 d-flex flex-column gap-3" style="min-height: 90vh;">

            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-6">Pesanan Selesai</span>
                <span class="text-primary fs-14px">Lihat Detail</span>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted fs-14px">INV/20240917/MPL/87637523</span>
                <span class="text-primary fs-14px">Lihat Invoice</span>
            </div>

            <div class="d-flex flex-column gap-3">
                <span class="fw-bold">Detail Produk</span>
                <div class="d-flex align-items-center product-info">

                    <img src="{{ asset('affan/img/bg-img/p4.jpg') }}" alt="Product Image" class="img-fluid"
                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                    <div class="ms-3 flex-grow-1 product-details">
                        <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">Premium
                            Quality</h6>
                        <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                        <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                style="color: #333;">{{ formatRupiah(70000) }}</span></p>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column gap-3">
                <span class="fw-bold fs-6">Detail Produk</span>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">Kurir</span>
                    <span class="text-muted fs-14px">JNE-Reguler</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">No Resi</span>
                    <span class="text-muted fs-14px">KHGDHVDTYVF</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">Alamat</span>
                    <span class="text-muted fs-14px">Jl. Kapten Halim, Pesawahan</span>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-6">Metode Pembayaran</span>
                <span class="text-muted fs-14px">BRI Virtual Account</span>
            </div>

            <div class="d-flex flex-column gap-3">
                <span class="fw-bold fs-6">Rincian Pembayaran</span>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">Total Harga</span>
                    <span class="text-muted fs-14px">{{ formatRupiah(70000) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">Total Diskon</span>
                    <span class="text-muted fs-14px">{{ formatRupiah(70000) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">Total Ongkos Kirim</span>
                    <span class="text-muted fs-14px">{{ formatRupiah(70000) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fs-14px">Total Tagihan</span>
                    <span class="text-dark fs-14px fw-bold">{{ formatRupiah(70000) }}</span>
                </div>
            </div>

            <a href="#" class="btn btn-primary">Beri Penilaian</a>
        </div>
    </div>




@endsection

@push('scripts')
    <script></script>
@endpush
