@extends('user.layouts.sub-app') @section('title', 'Dashboard') @push('styles')
<style>
    .product-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 5px;
    }

    .payment-summary h5 {
        font-size: 1.1rem;
    }

    .payment-summary .fw-bold {
        color: #333;
    }


    /* selector metode pengiriman */
    .courier-option {
        cursor: pointer;
    }

    .courier-option:hover {
        background-color: #f8f9fa;
        /* Light hover effect */
    }

    /* Hide all checkmarks initially */
    .checkmark {
        display: none;
    }

    /* Show checkmark when radio button is selected */
    .courier-option input[type="radio"]:checked~.checkmark {
        display: block;
    }

    /* Adjust label styling */
    label {
        cursor: pointer;
    }


    /* payment method */

    .payment-option {
        border-bottom: 1px solid #e5e5e5;
    }

    .payment-logo {
        width: 48px;
        height: auto;
    }

    .form-check-input {
        width: 1.5rem;
        height: 1.5rem;
        border: 2px solid #ccc;
        accent-color: #28a745;
        /* Green color when selected */
    }

    .btn-success {
        background-color: #28a745;
        font-weight: bold;
        font-size: 16px;
        padding: 10px;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-success:focus {
        box-shadow: none;
    }
</style>
@endpush @section('content')

<!-- Header Area-->
<x-user-header-back-title backUrl="{{ route('user.carts') }}" title="Pemesanan" />

<div class="mt-5 custom-mobile-container">
    <div class="container bg-white p-4 rounded shadow-sm">
        <!-- Address Section -->
        <a href="{{ route('user.addresses') }}"
            class="mb-4 p-3 border rounded d-flex align-items-center border rounded-lg">
            <i class="bi bi-geo-alt-fill text-primary me-2 fs-4"></i>
            <div>
                <span class="badge bg-primary text-white me-2">Rumah</span>
                <span class="fw-bold">Emina Cantik</span>
                <div class="text-muted small">
                    925 S Chugach St #APT 10, Alas...
                </div>
            </div>
            <div class="ms-auto text-muted">
                <i class="bi bi-chevron-right fs-5"></i>
            </div>
        </a>

        <!-- PRODUK -->
        <div class="border p-3 d-flex flex-column border mb-4 gap-4 rounded-lg">
            <span class="fs-5 fw-bold text-dark">Produk 1</span>
            <!-- Item Section -->
            <div class="d-flex align-items-center rounded">
                <img src="{{ asset('affan/img/bg-img/p2.jpg') }}" alt="Product Image" class="product-img me-3 rounded"
                    style="width: 80px; height: 80px; object-fit: cover" />
                <div>
                    <span class="fw-bold">Bluetooth Headphone</span><br />
                    <small class="text-muted">Size: XL</small><br />
                    <span class="text-primary fw-bold">1 x $40.50</span>
                </div>
            </div>

            <!-- Shipping Method Section -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#courierModal" class="d-flex align-items-center">
                <i class="bi bi-truck me-2 fs-4"></i>
                <div>
                    <span class="fw-bold">JNT Express (Rp 0)</span><br />
                    <small class="text-muted">Estimasi tiba 6-9 Okt</small>
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>

            <!-- Note to Seller Section -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#noteModal" class="d-flex align-items-center">
                <i class="bi bi-pencil-square me-2 fs-4"></i>
                <div>
                    <span class="fw-bold">Catatan Untuk Penjual</span><br />
                    <small class="text-muted">jangan salah warna mas</small>
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>
        </div>

        <!-- END PRODUK -->

        <!-- Voucher Section -->
        <a href="#" data-bs-toggle="modal" data-bs-target="#voucherModal"
            class="d-flex align-items-center mb-4 p-3 border bg-soft-green rounded-lg">
            <!-- jika kupon belum dipakai -->
            <i class="bi bi-percent text-primary me-2 fs-4"></i>
            <!-- jika kupon sudah dipakai -->
            <!-- <i class="bi bi-check-circle-fill text-primary me-2 fs-4"></i> -->

            <div>
                <span class="fw-bold text-dark">Tersedia 1 kupon/voucher</span><br />
                <small class="text-muted">Bisa hemat hingga Rp 36.000</small>
            </div>
            <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
        </a>

        <!-- Payment Method Section -->
        <a href="#" data-bs-toggle="modal" data-bs-target="#paymentModal"
            class="d-flex align-items-center mb-4 p-3 border rounded-lg">
            <i class="bi bi-credit-card me-2 fs-4"></i>
            <div>
                <span class="fw-bold">Metode Pembayaran</span><br />
                <small class="text-muted">Transfer Bank - Bank BRI</small>
            </div>
            <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
        </a>

        <!-- Payment Summary -->
        <div class="p-3 border rounded mb-4 border rounded-lg">
            <h5 class="fw-bold text-primary mb-3">Rincian Pembayaran</h5>
            <div class="d-flex justify-content-between">
                <span>Total Harga (3 barang)</span>
                <span>Rp 7.000</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Total Diskon</span>
                <span>Rp 7.000</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Total Ongkos Kirim</span>
                <span>Rp 7.000</span>
            </div>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total Tagihan</span>
                <span>Rp 7.000</span>
            </div>
        </div>

        <!-- Pay Button -->
        <div class="text-center">
            <a href="{{ route('user.payments.waiting') }}" class="btn btn-primary w-100 py-2 fw-light rounded-lg">
                Bayar Sekarang
            </a>
        </div>
    </div>
</div>

<x-user-modal-bottom title="Pilih Voucher" id="voucherModal">
    <!-- Body Content -->
    <div class="voucher-item border rounded mb-3 p-3">
        <div class="d-flex justify-content-between w-100">
            <h6 class="fw-bold text-primary mb-0">Diskon</h6>
            <span class="badge rounded-pill bg-pink text-danger d-block">
                <i class="bi bi-clock-fill"></i> 1:11:59:59
            </span>
        </div>

        <div class="d-flex justify-content-between w-100">
            <div>
                <div class="fw-bold text-dark">Rp 11.500</div>
                <small class="text-dark">Khusus Reguler</small>
            </div>
            <div class="d-flex align-items-end justify-content-end">
                <button class="btn btn-sm btn-primary mt-2">Gunakan</button>
            </div>
        </div>
    </div>

</x-user-modal-bottom>

<x-user-modal-bottom title="Metode Pengiriman" id="courierModal">
    <!-- Body Content -->
    <form action="#" method="#">
        @csrf
        <!-- SiCepat Gokil -->
        <div class="voucher-item border rounded mb-3 p-3 d-flex justify-content-between align-items-center courier-option"
            style="cursor: pointer;">
            <div class="d-flex flex-column">
                <label for="courier1" class="fw-bold text-dark" style="font-size: 14px; cursor: pointer;">
                    SiCepat Gokil (Rp 65.000)
                </label>
                <small class="text-muted">Estimasi tiba 12-14 Okt</small>
            </div>
            <!-- Hidden Radio Button -->
            <input type="radio" id="courier1" name="courier" value="sicepat_gokil" class="courier-radio"
                style="display: none;">
            <!-- Checkmark (Initially hidden) -->
            <i class="bi bi-check2-circle text-success fs-4 checkmark" style="display: none;"></i>
        </div>

        <!-- JNT Gokil -->
        <div class="voucher-item border rounded mb-3 p-3 d-flex justify-content-between align-items-center courier-option"
            style="cursor: pointer;">
            <div class="d-flex flex-column">
                <label for="courier2" class="fw-bold text-dark" style="font-size: 14px; cursor: pointer;">
                    JNT Gokil (Rp 65.000)
                </label>
                <small class="text-muted">Estimasi tiba 12-14 Okt</small>
            </div>
            <!-- Hidden Radio Button -->
            <input type="radio" id="courier2" name="courier" value="jnt_gokil" class="courier-radio"
                style="display: none;">
            <!-- Checkmark (Initially hidden) -->
            <i class="bi bi-check2-circle text-success fs-4 checkmark" style="display: none;"></i>
        </div>

        <!-- Submit Button -->
        <div class="border-top mt-3">
            <button type="submit" class="btn btn-primary rounded-lg w-100">Simpan</button>
        </div>
    </form>


</x-user-modal-bottom>

<x-user-modal-bottom title="Masukan Catatan" id="paymentModal">
    <!-- Body Content -->
    <form action="#" method="POST">
        @csrf

        <!-- Payment Option: PayPal -->
        <div class="payment-option d-flex align-items-center justify-content-between py-3">
            <div class="d-flex align-items-center">
                <input type="radio" id="paypal" name="payment_method" value="paypal"
                    class="form-check-input me-2">
                <img src="{{ asset('affan/img/bg-img/p4.jpg') }}" alt="PayPal" class="payment-logo rounded-lg me-2"
                    style="object-fit: cover;">
                <div>
                    <span class="fw-bold">PayPal</span><br>
                    <small class="text-muted">0101010101010101</small>
                </div>
            </div>
        </div>

        <!-- Payment Option: Visa -->
        <div class="payment-option d-flex align-items-center justify-content-between py-3">
            <div class="d-flex align-items-center">
                <input type="radio" id="visa" name="payment_method" value="visa"
                    class="form-check-input me-2">
                <img src="{{ asset('affan/img/bg-img/p5.jpg') }}" alt="PayPal"
                    class="payment-logo rounded-lg me-2" />
                <div>
                    <span class="fw-bold">Visa</span><br>
                    <small class="text-muted">0101010101010101</small>
                </div>
            </div>
        </div>


        <!-- Submit Button -->
        <div class="mt-4">
            <button type="submit" class="btn btn-success rounded-lg w-100">Pilih</button>
        </div>
    </form>

</x-user-modal-bottom>

<x-user-modal-bottom title="Masukan Catatan" id="noteModal">
    <!-- Body Content -->
    <form action="#" method="POST">
        @csrf

        <!-- Textarea with placeholder -->
        <div class="mb-3">
            <textarea class="form-control" id="note" name="note" rows="4" maxlength="275"
                placeholder="Pastikan tidak ada data pribadi, ya." oninput="updateCharacterCount()"></textarea>
            <small class="text-muted" id="charCount">275 karakter tersisa</small>
        </div>

        <!-- Submit Button -->
        <div class="mt-3">
            <button type="submit" class="btn btn-primary rounded-lg w-100">Simpan</button>
        </div>
    </form>
</x-user-modal-bottom>




@endsection

@push('scripts')
<script>
    document.querySelectorAll('.courier-option').forEach(item => {
        item.addEventListener('click', function() {
            // Find and check the radio button inside the clicked item
            const radio = this.querySelector('.courier-radio');
            radio.checked = true;

            // Remove checkmarks from other options
            document.querySelectorAll('.checkmark').forEach(check => check.style.display = 'none');

            // Show checkmark for the selected option
            this.querySelector('.checkmark').style.display = 'block';
        });
    });


    function updateCharacterCount() {
        const textarea = document.getElementById('note');
        const charCount = document.getElementById('charCount');
        const remaining = 275 - textarea.value.length;
        charCount.textContent = `${remaining} karakter tersisa`;
    }

    // Kembali ke halaman sebelumnya
    document.addEventListener('DOMContentLoaded', function() {
        let history = JSON.parse(localStorage.getItem('navigation_history')) || [];
        let currentUrl = window.location.href;

        // Cek apakah URL saat ini sudah ada di bagian paling akhir history
        if (!history.length || history[history.length - 1] !== currentUrl) {
            history.push(currentUrl); // Tambahkan URL saat ini
            localStorage.setItem('navigation_history', JSON.stringify(history));
        }
    });
</script>
@endpush
