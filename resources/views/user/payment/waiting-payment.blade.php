@extends('user.layouts.sub-app')
@section('title', 'Menunggu Pembayaran')

@push('styles')
    <style>
        /* Countdown Section */
        .payment-info {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .payment-info .icon {
            font-size: 1.5rem;
            color: #28a745;
        }

        .payment-info .countdown {
            background-color: #fae5e5;
            border-radius: 20px;
            padding: 0.25rem 0.75rem;
            color: #dc3545;
            font-weight: 500;
            font-size: 14px;
        }

        /* Payment Method Section */
        .payment-method {
            padding: 0.75rem 0;
        }

        .payment-method img {
            width: 40px;
            margin-right: 0.75rem;
        }

        .more-options {
            font-size: 1.2rem;
            color: #6c757d;
            cursor: pointer;
        }

        /* Modal Styling */
        .modal-header {
            border-bottom: 1px solid #dee2e6;
        }

        .modal-footer {
            border-top: none;
        }
    </style>
@endpush

@section('content')

    <!-- component user header main with back -->
    <x-user-header-back-title href="{{ route('user.transactions') }}" title="Menunggu Pembayaran" />

    <div class="page-content-wrapper">
        <div class="container custom-mobile-container bg-white pt-3 pb-5 mb-5">
            <!-- Payment Info Section -->
            <div class="payment-info d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="bi bi-clock-history icon"></i>
                    <div class="ms-2">
                        <span class="fw-bold">Bayar sebelum</span><br>
                        <small class="text-muted">08 Okt 2024, 10:35 WIB</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="countdown me-1">
                        <i class="bi bi-clock-fill"></i> 23:59:59
                    </div>
                    <!-- More options (three dots) -->
                    <div class="dropdown">
                        <i class="bi bi-three-dots-vertical more-options" id="moreOptionsDropdown"
                            data-bs-toggle="dropdown"></i>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="moreOptionsDropdown">
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#cancelModal">
                                    <i class="bi bi-trash-fill me-2"></i>Batalkan Transaksi</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Selected Payment Method -->
            <div class="payment-method d-flex justify-content-between mb-4 p-3 border rounded-lg">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('affan/img/bg-img/p5.jpg') }}" alt="PayPal" class="rounded-lg"
                        style="width: 46px; height:auto; object-fit:cover;">
                    <div><span class="fw-bold">PayPal</span><br />
                        <small class="text-muted">0101010101010101</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard('0101010101010101')">
                        Salin
                    </button>
                </div>
            </div>

            <!-- Total Payment Section -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">Total Pembayaran</span>
                <span class="fw-bold fs-5">Rp 144.490</span>
            </div>
        </div>
    </div>

    <!-- Footer with Payment Button -->
    <div class="container footer-nav-area" id="footerNav" style="height: 64px">
        <div class="container">
            <div class="footer-nav position-relative d-flex justify-content-center align-items-center">
                <div class="container d-flex justify-content-between align-items-center">
                    <div class="d-flex flex-column">
                        <span class="text-muted" style="font-size: 14px">Total Pembayaran
                        </span>
                        <span class="fw-bold text-dark fs-6">Rp&nbsp;144.490</span>
                    </div>
                    <a href="{{ route('user.payments.procedures') }}" class="btn btn-outline-primary btn-sm">Lihat Cara
                        Bayar</a>
                </div>
            </div>
        </div>
    </div>


    <x-user-modal-bottom id="cancelModal" title="Batalkan Pesanan">
        <p>Anda yakin akan membatalkan pesanan ini?</p>
        <hr />

        <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Tidak</button>
            <button type="button" class="btn btn-danger">Ya, Batalkan</button>
        </div>
    </x-user-modal-bottom>

@endsection

@push('scripts')
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            alert('Copied to clipboard: ' + text);
        }
    </script>
@endpush
