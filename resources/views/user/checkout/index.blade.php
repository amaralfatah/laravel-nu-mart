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

<x-user-header-back-title href="{{ url('/') }}" title="Pemesanan" />
{{-- <x-user-header-back-title title="Pemesanan" href="{{ route($lastRoute) }}" /> --}}

{{-- Ubah kondisi untuk mengecek keberadaan $items --}}
@if (isset($items) && count($items) > 0)
    <div class="custom-container container">
        @php
            $alamat = \App\Models\User\AlamatUserModel::where('user_id', Auth::user()->id)
                ->where('is_active', true)
                ->first(); // Ubah get() menjadi first() karena kita hanya butuh satu alamat aktif
        @endphp

        <!-- Address Section -->
        <a class="d-flex align-items-center mb-4 rounded border p-3" href="{{ route('user.addresses') }}">
            @if ($alamat)
                <i class="bi bi-geo-alt-fill text-primary fs-4 me-2"></i>
                <div class="d-flex flex-column">
                    <div class="d-flex flex-row">
                        <span class="badge bg-primary me-2">{{ $alamat->label_alamat }}</span>
                        <span class="fw-bold">{{ $alamat->nama }}</span>
                    </div>
                    <div class="text-muted small truncate">
                        {{ $alamat->alamat }}, {{ $alamat->kabupaten }}, {{ $alamat->provinsi }}
                    </div>
                </div>
            @else
                <div class="w-100 text-center">
                    <p class="mb-2">Anda belum memilih alamat pengiriman</p>
                    <a class="btn btn-primary" href="{{ route('user.addresses.add') }}">Tambah Alamat</a>
                </div>
            @endif
        </a>

        <!-- Products Section -->
        <div class="mb-4">
            <h5 class="fw-bold mb-3">Data Pesanan</h5>
            @foreach ($items as $item)
                @if (isset($item['product']) && isset($item['variant']) && isset($item['subVariant']))
                    <div class="d-flex align-items-center border-bottom p-3">
                        <img class="me-3 rounded"
                            src="{{ asset('fotoproduk/' . $item['product']->fotoproduk->first()->nama) }}"
                            style="width: 80px; height: 80px; object-fit: cover">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $item['product']->nama }}</h6>
                            <p class="text-muted mb-1">
                                {{ $item['variant']->nama }} - {{ $item['subVariant']->nama }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-primary">{{ $item['qty'] }} x Rp
                                    {{ number_format($item['price'], 0, ',', '.') }}</span>
                                <span class="fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Shipping Method Section -->
        <div class="d-flex flex-column align-items-center mb-4 gap-2 rounded-lg border p-3">
            <a class="d-flex align-items-center w-100" data-bs-toggle="modal" data-bs-target="#courierModal"
                href="#">
                <i class="bi bi-truck fs-4 me-2"></i>
                <div>
                    <span class="fw-bold">Pilih Pengiriman</span><br />
                    <small class="text-muted" id="deskripsi" style="display: block">
                        Dapatkan pengiriman cepat dan gratis
                    </small>
                    <small class="text-muted" id="kurirInput" style="display: none"></small>
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>
            <hr class="w-100">
            <!-- Note to Seller Section -->
            <a class="d-flex align-items-center w-100" data-bs-toggle="modal" data-bs-target="#noteModal"
                href="#">
                <i class="bi bi-pencil-square fs-4 me-2"></i>
                <div>
                    <span class="fw-bold">Catatan Untuk Penjual</span><br />
                    {{-- <small class="text-muted truncate">jangan salah warna mas</small> --}}
                    <input class="text-muted form-control-plaintext truncate" id="catatan" type="text" disabled
                        placeholder="Catatan Untuk Penjual">
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>
        </div>

        <!-- Voucher Section -->
        {{-- <a href="#" data-bs-toggle="modal" data-bs-target="#voucherModal"class="d-flex align-items-center mb-4 p-3 border bg-soft-green rounded-lg"> --}}
        <a data-bs-toggle="modal"
            data-bs-target="#voucherModal"class="d-flex align-items-center mb-4 p-3 border rounded-lg" href="#">
            <!-- jika kupon belum dipakai -->
            <i class="bi bi-percent text-primary fs-4 me-2"></i>
            <!-- jika kupon sudah dipakai -->
            <!-- <i class="bi bi-check-circle-fill text-primary fs-4 me-2"></i> -->

            <div>
                <span class="fw-bold text-dark">Pilih Voucher</span><br />
                <small class="text-muted">Gunakan voucher untuk promo setiap pembelian!</small>
            </div>
            <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
        </a>

        <!-- Payment Method Section -->
        <a class="d-flex align-items-center mb-4 rounded-lg border p-3" data-bs-toggle="modal"
            data-bs-target="#paymentModal" href="#">
            <i class="bi bi-credit-card fs-4 me-2"></i>
            <div>
                <span class="fw-bold">Metode Pembayaran</span><br />
                <input class="text-muted form-control-plaintext truncate" id="pembayaranInput" type="text"
                    style="cursor: pointer" disabled placeholder="Pilih metode pembayaran belanja kamu!">
                <small class="text-muted"></small>
            </div>
            <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
        </a>

        <!-- Payment Summary -->
        <div class="mb-4 rounded border p-3">
            <h5 class="fw-bold text-primary mb-3">Rincian Pembayaran</h5>
            <div class="d-flex justify-content-between mb-2">
                <span>Total Harga ({{ collect($items)->sum('qty') }} barang)</span>
                <span>Rp {{ number_format(collect($items)->sum('subtotal'), 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Total Ongkos Kirim</span>
                <span>Rp 0</span>
            </div>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total Tagihan</span>
                <span class="totalPrice">Rp {{ number_format(collect($items)->sum('subtotal'), 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Checkout Button -->
        <button class="btn btn-primary w-100 mb-4 py-2" onclick="submitForm()">
            Bayar Sekarang
        </button>
    </div>
@else
    <div class="container py-5 text-center">
        <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
        <p class="mt-3">Tidak ada produk yang dipilih untuk checkout</p>
        <a class="btn btn-primary mt-2" href="{{ route('user.dashboard') }}">
            Kembali ke Beranda
        </a>
    </div>
@endif

{{-- modal diskon --}}
<x-user-modal-bottom id="voucherModal" title="Pilih Voucher">
    <!-- Body Content -->
    {{-- <div class="voucher-item border rounded mb-3 p-3">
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
    </div> --}}
    <div class="voucher-item mb-3 p-3 text-center">
        <h6 class="fw-bold text-muted">Voucher Tidak Tersedia</h6>
        <p class="text-muted mb-0">Maaf, kamu tidak mempunyai kode voucher.</p>
    </div>

</x-user-modal-bottom>

<x-user-modal-bottom id="courierModal" title="Metode Pengiriman">
    <!-- Body Content -->
    @php
        $kurir = \App\Models\Admingudang\DeliveryService::all();
    @endphp
    @foreach ($kurir as $kurirItem)
        <div class="voucher-item d-flex justify-content-between align-items-center courier-option mb-3 rounded border p-3"
            style="cursor: pointer;">
            <div class="d-flex flex-column">
                <label class="fw-bold text-dark" for="courier{{ $loop->index }}"
                    style="font-size: 14px; cursor: pointer;">
                    {{ $kurirItem->nama }} (Rp 0)
                </label>
                <small class="text-muted">
                    Estimasi tiba {{ \Carbon\Carbon::now()->format('d') }} -
                    {{ \Carbon\Carbon::now()->addDays(2)->format('d') }}
                    {{ \Carbon\Carbon::now()->locale('id_ID')->format('F') }}
                </small>
            </div>
            <input class="courier-radio" id="courier{{ $loop->index }}" name="courier" type="radio"
                value="{{ $kurirItem->nama }}" style="display: none;">
            <i class="bi bi-check2-circle text-success fs-4 checkmark" style="display: none;"></i>
        </div>
    @endforeach

    <!-- Submit Button -->
    <div class="border-top mt-3">
        <button class="btn btn-primary w-100 rounded-lg" data-bs-dismiss="modal" type="button" aria-label="Close"
            onclick="buttonPengiriman()">Simpan</button>
    </div>
</x-user-modal-bottom>

{{-- Metode pembayaran --}}
<x-user-modal-bottom id="paymentModal" title="Metode Pembayaran">
    <!-- Body Content -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input class="form-check-input me-2" id="paypal" name="payment_method" type="radio"
                value="paypal">
            <img class="payment-logo me-2 rounded-lg"
                src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Paypal_2014_logo.png" alt="PayPal"
                style="object-fit: cover;">
            <div>
                <span class="fw-bold namaBank">PayPal</span><br>
                <small class="text-muted nomorBank">366-287-***</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Visa -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input class="form-check-input me-2" id="visa" name="payment_method" type="radio"
                value="visa">
            <img class="payment-logo me-2 rounded-lg" src="https://i.ibb.co.com/jkTkWDG/58482363cef1014c0b5e49c1.png"
                alt="PayPal" />
            <div>
                <span class="fw-bold namaBank">Visa</span><br>
                <small class="text-muted nomorBank">3333-58-****</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Dana -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input class="form-check-input me-2" id="dana" name="payment_method" type="radio"
                value="dana">
            <img class="payment-logo me-2 rounded-lg"
                src="https://i.pinimg.com/originals/2b/1f/11/2b1f11dec29fe28b5137b46fffa0b25f.png" alt="PayPal" />
            <div>
                <span class="fw-bold namaBank">Dana</span><br>
                <small class="text-muted nomorBank">{{ Auth::user()->phone }}</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Gopay -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input class="form-check-input me-2" id="gopay" name="payment_method" type="radio"
                value="gopay">
            <img class="payment-logo me-2 rounded-lg"
                src="https://static.vecteezy.com/system/resources/thumbnails/028/766/371/small_2x/gopay-payment-icon-symbol-free-png.png"
                alt="PayPal" />
            <div>
                <span class="fw-bold namaBank">Gopay</span><br>
                <small class="text-muted nomorBank">{{ Auth::user()->phone }}</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Gopay -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input class="form-check-input me-2" id="cod" name="payment_method" type="radio"
                value="cod">
            <img class="payment-logo me-2 rounded-lg" src="https://cdn-icons-png.flaticon.com/512/9198/9198191.png"
                alt="COD" />
            <div>
                <span class="fw-bold namaBank">Cash On Delivery (COD)</span><br>
                <small class="text-muted nomorBank">Bayar di tempat</small>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="mt-4">
        <button class="btn btn-success w-100 rounded-lg" data-bs-dismiss="modal" type="button" aria-label="Close"
            onclick="buttonPembayaran()">Pilih</button>
    </div>

</x-user-modal-bottom>

{{-- Modal Catatan --}}
<x-user-modal-bottom id="noteModal" title="Masukan Catatan">
    <!-- Body Content -->
    <div class="mb-3">
        <textarea class="form-control" id="catatanModal" name="note" rows="4" maxlength="275"
            placeholder="Pastikan tidak ada data pribadi, ya." oninput="updateCharacterCount()"></textarea>
        <small class="text-muted" id="charCount">275 karakter tersisa</small>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary w-100 rounded-lg" data-bs-dismiss="modal" type="button" aria-label="Close"
            onclick="buttonCatatan()">Simpan</button>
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
        const textarea = document.getElementById('catatanModal');
        const charCount = document.getElementById('charCount');
        const remaining = 275 - textarea.value.length;
        charCount.textContent = `${remaining} karakter tersisa`;
    }

    function buttonPengiriman() {
        kurirTerpilih = document.querySelector('input[name="courier"]:checked');
        if (kurirTerpilih) {
            document.getElementById('kurirInput').textContent = kurirTerpilih.value;
            document.getElementById('kurirInput').style.display = 'block';
            document.getElementById('deskripsi').style.display = 'none';
        } else {
            document.getElementById('deskripsi').style.display = 'block';
            document.getElementById('kurirInput').style.display = 'none';
        }
    }

    function buttonCatatan() {
        catatan = document.getElementById('catatan').value = "";
        catatamanModal = document.getElementById('catatanModal').value;
        document.getElementById('catatan').value = catatamanModal;
    }

    function buttonPembayaran() {
        // Kosongkan input pembayaran
        document.getElementById('pembayaranInput').value = "";

        // Temukan radio input yang dipilih
        const selectedPaymentOption = document.querySelector('input[name="payment_method"]:checked');

        if (selectedPaymentOption) {
            // Ambil elemen pembayaran yang sesuai dengan opsi yang dipilih
            const paymentContainer = selectedPaymentOption.closest('.payment-option');
            const paymentMethod = paymentContainer.querySelector('.namaBank').textContent;
            const accountNumber = paymentContainer.querySelector('.nomorBank').textContent;

            // Masukkan hasil ke dalam input dan tampilkan di konsol
            document.getElementById('pembayaranInput').value = paymentMethod + ' - ' + accountNumber
        } else {
            console.log("Tidak ada metode pembayaran yang dipilih.");
        }
    }

    function submitForm() {
        // Validasi alamat
        if (!@json($alamat)) {
            Toastify({
                text: "Silahkan pilih alamat terlebih dahulu!",
                duration: 3000,
                gravity: "top",
                position: 'center',
                style: {
                    background: "#f3616d"
                }
            }).showToast();
            return;
        }

        // Validasi metode pengiriman dan pembayaran
        const kurirInput = document.getElementById('kurirInput');
        const shipping = kurirInput ? kurirInput.textContent : null;
        const pembayaranInput = document.getElementById('pembayaranInput');
        const payment = pembayaranInput ? pembayaranInput.value : null;

        // Debug log
        console.log('Shipping:', shipping);
        console.log('Payment:', payment);

        if (!shipping) {
            Toastify({
                text: "Pilih metode pengiriman!",
                duration: 3000,
                gravity: "top",
                position: 'center',
                style: {
                    background: "#f3616d"
                }
            }).showToast();
            return;
        }

        if (!payment) {
            Toastify({
                text: "Pilih metode pembayaran!",
                duration: 3000,
                gravity: "top",
                position: 'center',
                style: {
                    background: "#f3616d"
                }
            }).showToast();
            return;
        }

        // Persiapkan data untuk checkout
        const itemsData = @json($items).map(item => ({
            subVariant: item.subVariant.id,
            product_id: item.product.id,
            product_name: item.product.nama,
            variant_name: item.variant.nama,
            subvariant_name: item.subVariant.nama,
            qty: item.qty,
            price: item.price,
            total: item.subtotal
        }));

        const data = {
            items: itemsData,
            shipping_method: shipping,
            payment_method: payment.split(' - ')[0],
            catatan: document.getElementById('catatan').value || 'tidak ada catatan',
            total_price: @json(collect($items)->sum('subtotal')),
            final_price: @json(collect($items)->sum('subtotal')),
            type: 'online'
        };

        console.log('Checkout Data:', data); // Debug log

        // Kirim request checkout
        fetch(`{{ route('user.checkouts.post') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json', // Tambahkan ini
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        try {
                            // Coba parse sebagai JSON
                            const json = JSON.parse(text);
                            throw new Error(json.message || 'Terjadi kesalahan pada server');
                        } catch (e) {
                            // Jika bukan JSON, tampilkan error asli
                            console.error('Response:', text);
                            throw new Error('Terjadi kesalahan pada server');
                        }
                    });
                }
                return response.json();
            })
            .then(result => {
                if (result.success) {
                    Toastify({
                        text: "Pembayaran berhasil!",
                        duration: 3000,
                        gravity: "top",
                        position: 'center',
                        style: {
                            background: "#28a745"
                        }
                    }).showToast();

                    setTimeout(() => {
                        window.location.href = "{{ route('user.transactions') }}";
                    }, 1000);
                } else {
                    throw new Error(result.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Toastify({
                    text: error.message || 'Terjadi kesalahan',
                    duration: 3000,
                    gravity: "top",
                    position: 'center',
                    style: {
                        background: "#f3616d"
                    }
                }).showToast();
            });
    }
</script>
<script>
    window.addEventListener('load', function() {
        if (sessionStorage.getItem('needsReload') === 'true') {
            sessionStorage.removeItem('needsReload');
            location.reload();
        }
    });
</script>
@endpush
