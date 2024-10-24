@extends('user.layouts.sub-app')
@section('title', 'Tatacara Pembayaran')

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
    <x-user-header-back-title href="{{ route('user.payments.waiting') }}" title="Tata Cara Pembayaran" />

    <div class="container custom-container ">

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

            </div>
        </div>

        <!-- Payment Method and Details -->
        <div class="mb-4">
            <!-- Payment Method Section -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold" style="font-size: 14px;">BRI Virtual Account</span>
                <img src="{{ asset('affan/img/bg-img/p3.jpg') }}" alt="payment method" class="rounded-lg"
                    style="width: 46px; height:auto;">
            </div>

            <!-- Virtual Account Number Section -->
            <div class="d-flex flex-column mb-3">
                <span class="text-muted fw-light" style="font-size: 12px;">Nomor Virtual Account</span>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="font-size: 16px;">199927611111</span>
                    <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard('199927611111')">
                        Salin
                    </button>
                </div>
            </div>

            <!-- Total Amount Section -->
            <div class="d-flex flex-column">
                <span class="text-muted fw-light" style="font-size: 12px;">Total Tagihan</span>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="font-size: 16px;">Rp 120.000</span>
                    <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard('120000')">
                        Salin
                    </button>
                </div>
            </div>
        </div>

        <div class="accordion mt-3" id="basicaccordion">

            <!-- Single accordion-->
            <div class="accordion-item">
                <div class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                        aria-expanded="true" aria-controls="collapseOne">What is PWA
                        ready?</button>
                </div>
                <div class="accordion-collapse collapse show" id="collapseOne" aria-labelledby="headingOne"
                    data-bs-parent="#basicaccordion">
                    <div class="accordion-body">
                        <p class="mb-0">Hello, I am very basic accordion. I am number one.</p>
                    </div>
                </div>
            </div>
            <!-- Single accordion-->
            <div class="accordion-item">
                <div class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">What is
                        refund policy?</button>
                </div>
                <div class="accordion-collapse collapse" id="collapseTwo" aria-labelledby="headingTwo"
                    data-bs-parent="#basicaccordion">
                    <div class="accordion-body">
                        <p class="mb-0">Hello, I am very basic accordion. I am number two.</p>
                    </div>
                </div>
            </div>
            <!-- Single accordion-->
            <div class="accordion-item">
                <div class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Can it
                        accept Paypal?</button>
                </div>
                <div class="accordion-collapse collapse" id="collapseThree" aria-labelledby="headingThree"
                    data-bs-parent="#basicaccordion">
                    <div class="accordion-body">
                        <p class="mb-0">Hello, I am very basic accordion. I am number three.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>




@endsection

@push('scripts')
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            alert('Copied to clipboard: ' + text);
        }
    </script>
@endpush
