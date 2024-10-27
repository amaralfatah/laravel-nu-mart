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

    .truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }
</style>
@endpush @section('content')

<x-user-header-back-title title="Pemesanan" href="{{ url('/') }}" />
{{-- <x-user-header-back-title title="Pemesanan" href="{{ route($lastRoute) }}" /> --}}

@if (isset($_GET['product']))
    <div class="container custom-container">
        @php
            $alamat = \App\Models\User\AlamatUserModel::where('user_id', Auth::user()->id)
                ->where('is_active', true)
                ->get();
        @endphp
        <!-- Address Section -->
        <a href="{{ route('user.addresses') }}"
            class="mb-4 p-3 border rounded d-flex align-items-center border rounded-lg">
            <i class="bi bi-geo-alt-fill text-primary me-2 fs-4"></i>
            <div class="d-flex flex-column">
                <div class="d-flex flex-row">
                    <span class="badge bg-primary text-white me-2">{{ $alamat->value('label_alamat') }}</span>
                    <span class="fw-bold">{{ $alamat->value('nama') }}</span>
                </div>
                <div class="text-muted small truncate">
                    {{ $alamat->value('alamat') }}, {{ $alamat->value('kabupaten') }}, {{ $alamat->value('provinsi') }}
                </div>
            </div>
            <div class="ms-auto text-muted">
                <i class="bi bi-chevron-right fs-5"></i>
            </div>
        </a>
        <!-- PRODUK -->
        <span class="fs-5 fw-bold text-dark">List Pesanan</span>
        @php
            $produk = \App\Models\Admingudang\ProdukModel::where('id', $_GET['product'])->get();
            $fotoProduk = \App\Models\Admingudang\FotoprodukModel::where('produk_id', $_GET['product'])->get();
            $varian = \App\Models\Admingudang\VariasiModel::where('id', $_GET['variant'])->get();
            $subVarian = \App\Models\Admingudang\SubVariasiModel::where('id', $_GET['subVariant'])->get();
        @endphp
        <div class="border p-3 d-flex flex-column border mb-4 gap-4 rounded-lg mt-3">
            <!-- Item Section -->
            <div class="d-flex align-items-center rounded">
                <img src="{{ asset('fotoProduk') }}/{{ $fotoProduk->value('nama') }}" alt="$fotoProduk->value('nama')"
                    class="product-img me-3 rounded" style="width: 80px; height: 80px; object-fit: cover" />
                <div>
                    <span class="fw-bold">{{ $produk->value('nama') }}</span><br />
                    <small class="text-muted">{{ $varian->value('nama') }} -
                        {{ $subVarian->value('nama') }}</small><br />
                    <span class="text-primary fw-bold">{{ $_GET['qty'] }} x
                        Rp {{ number_format($subVarian->value('harga_jual'), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <!-- END PRODUK -->

        <!-- Shipping Method Section -->
        <div class="d-flex flex-column align-items-center mb-4 p-3 border rounded-lg gap-2">
            <a href="#" data-bs-toggle="modal" data-bs-target="#courierModal"
                class="d-flex align-items-center w-100">
                <i class="bi bi-truck me-2 fs-4"></i>
                <div>
                    <span class="fw-bold">JNT Express (Rp 0)</span><br />
                    <small class="text-muted">Estimasi tiba 6-9 Okt</small>
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>
            <hr class="w-100">
            <!-- Note to Seller Section -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#noteModal"
                class="d-flex align-items-center w-100">
                <i class="bi bi-pencil-square me-2 fs-4"></i>
                <div>
                    <span class="fw-bold">Catatan Untuk Penjual</span><br />
                    <small class="text-muted truncate">jangan salah warna mas</small>
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>
        </div>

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
@else
    <script>
        window.location.href = "{{ url('404') }}";
    </script>
@endif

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
                <img src="{{ asset('affan/img/bg-img/p4.jpg') }}" alt="PayPal"
                    class="payment-logo rounded-lg me-2" style="object-fit: cover;">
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
</script>
@endpush
