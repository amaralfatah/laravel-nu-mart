@extends('user.layouts.app')
@section('title', 'Transaction')

@push('styles')
    <style>
        .product-info {
            border: 1px solid #f1f1f1;
            padding: 10px;
            border-radius: 8px;
        }

        .product-details {
            border-left: 1px solid #f1f1f1;
        }

        .product-details h6 {
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
        }

        .product-details p {
            font-size: 0.9rem;
        }

        .product-details p span {
            color: #333;
        }

        .product-details p span.fw-bold {
            font-weight: 600;
        }

        .product-details p span.text-muted {
            color: #6c757d;
        }

        .product-details p span.text-primary {
            color: #007bff;
        }

        .product-details p span.text-success {
            color: #28a745;
        }

        .product-details p span.text-danger {
            color: #dc3545;
        }

        .product-details p span.text-warning {
            color: #ffc107;
        }

        .product-details p span.text-info {
            color: #17a2b8;
        }

        .product-details p span.text-light {
            color: #f8f9fa;
        }

        .product-details p span.text-dark {
            color: #343a40;
        }

        .product-details p span.text-white {
            color: #fff;
        }

        .product-details p span.text-body {
            color: #212529;
        }

        .product-details p span.text-muted {
            color: #6c757d;
        }

        .product-details p span.text-black-50 {
            color: rgba(0, 0, 0, 0.5);
        }

        .product-details p span.text-white-50 {
            color: rgba(255, 255, 255, 0.5);
        }

        .product-details p span.text-break {
            word-break: break-word;
        }

        .product-details p span.text-capitalize {
            text-transform: capitalize;
        }

        .product-details p span.text-lowercase {
            text-transform: lowercase;
        }

        .product-details p span.text-uppercase {
            text-transform: uppercase;
        }

        .product-details p span.text-monospace {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }
    </style>
@endpush

@section('content')

    <x-user-header-back-title title="Rincian Pengembalian" backUrl="{{ route('user.transactions') }}" />
    <div class="page-content-wrapper">
        <div class="container bg-white p-3 mb-5" style="min-height: 90vh;">
            <div class="d-flex justify-content-between align-items-center p-3 rounded-lg" style="background-color: #f9f9f9;">
                <div class="d-flex align-items-center">

                    {{-- <div class="ms-2">
                        <span class="fw-bold fs-14px">Pesanan telah diterima</span>
                        <p class="mb-0 text-muted fs-14px">08 Okt 2024, 10:35 WIB</p>
                    </div> --}}
                </div>
                <div class="d-flex flex-row">
                    <span class="badge text-danger fs-14px">Menunggu Pengembalian Barang</span>
                    {{-- <span class="badge text-dark fs-14px">Menunggu Validasi Barang</span>
                    <span class="badge text-info fs-14px">Menunggu Pencairan Dana</span> --}}

                </div>
            </div>


            <div class="p-3">
                <!-- Product Info Card -->
                <div class="d-flex align-items-center product-info">
                    <img src="{{ asset('affan/img/bg-img/p4.jpg') }}" alt="Product Image" class="img-fluid"
                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                    <div class="ms-3 flex-grow-1 product-details">
                        <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">Premium
                            Quality</h6>
                        <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                        <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold" style="color: #333;">Rp
                                {{ number_format(70550, 0, ',', '.') }}</span></p>
                    </div>
                </div>

                <!-- Refund Total  -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="d-flex flex-column">
                        <span class="mb-1 fw-bold">Jumlah Pengembalian Dana</span>

                    </div>
                    <div>
                        <span class="mb-0 fw-bold">Rp
                            {{ number_format(20000, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Date  -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="d-flex flex-column">
                        <span class="mb-1 fw-bold">Diajukan Pada</span>

                    </div>
                    <div>
                        <span class="mb-0 fw-bold">12 Feb 2023 09:55
                        </span>
                    </div>
                </div>

                <!-- Alasan  -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="d-flex flex-column">
                        <span class="mb-1 fw-bold">Alasan</span>

                    </div>
                    <div>
                        <span class="mb-0 fw-bold">Produk tidak sesuai
                        </span>
                    </div>
                </div>

                <!-- Deskripsi  -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="d-flex flex-column">
                        <span class="mb-1 fw-bold">Deskripsi</span>

                    </div>
                    <div>
                        <span class="mb-0 fw-bold">anuya itu
                        </span>
                    </div>
                </div>


                <!-- Tambah Foto dan Video -->
                <div class="mt-3">
                    <button class="btn btn-outline-primary w-100 mb-2 d-flex align-items-center justify-content-center">
                        <i class="bi bi-camera-video-fill me-2" style="color: #32CD32;"></i>
                    </button>
                    <button class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-image-fill me-2" style="color: #32CD32;"></i>
                    </button>
                </div>

                <!-- Tombol Kirim -->
                <button class="btn btn-primary w-100 mt-3">Batalkan Pengajuan</button>
            </div>
        </div>
    </div>

    <x-user-modal-bottom title="Alasan Pengembalian" id="returnReasonModal">
        <form action="#">
            @csrf
            <div class="form-check border-bottom py-3 px-6">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                <label class="form-check-label" for="flexRadioDefault1">
                    Produk cacat
                </label>
            </div>
            <div class="form-check border-bottom py-3 px-6 mt-3">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                <label class="form-check-label" for="flexRadioDefault1">
                    Produk tidak sesuai
                </label>
            </div>
            <div class="form-check border-bottom py-3 px-6 mt-3">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                <label class="form-check-label" for="flexRadioDefault1">
                    Produk tidak ori
                </label>
            </div>
            <div class="form-check border-bottom py-3 px-6 mt-3">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                <label class="form-check-label" for="flexRadioDefault1">
                    Produk berbeda dengan deskripsi
                </label>
            </div>
            <div class="btn btn-primary rounded-lg w-100 border-bottom  mt-3">Konfirmasi</div>
        </form>
    </x-user-modal-bottom>



@endsection

@push('scripts')
    <script></script>
@endpush
