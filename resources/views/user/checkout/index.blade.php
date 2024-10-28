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
        <span class="fs-5 fw-bold text-dark">Data Pesanan</span>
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
                    {{-- <small class="text-muted truncate">jangan salah warna mas</small> --}}
                    <input type="text" id="catatan" class="text-muted truncate form-control-plaintext" disabled
                        placeholder="Catatan Untuk Penjual">
                </div>
                <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
            </a>
        </div>

        <!-- Voucher Section -->
        {{-- <a href="#" data-bs-toggle="modal" data-bs-target="#voucherModal"class="d-flex align-items-center mb-4 p-3 border bg-soft-green rounded-lg"> --}}
        <a href="#" data-bs-toggle="modal"
            data-bs-target="#voucherModal"class="d-flex align-items-center mb-4 p-3 border rounded-lg">
            <!-- jika kupon belum dipakai -->
            <i class="bi bi-percent text-primary me-2 fs-4"></i>
            <!-- jika kupon sudah dipakai -->
            <!-- <i class="bi bi-check-circle-fill text-primary me-2 fs-4"></i> -->

            <div>
                <span class="fw-bold text-dark">Pilih Voucher</span><br />
                <small class="text-muted">Gunakan voucher untuk promo setiap pembelian!</small>
            </div>
            <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
        </a>

        <!-- Payment Method Section -->
        <a href="#" data-bs-toggle="modal" data-bs-target="#paymentModal"
            class="d-flex align-items-center mb-4 p-3 border rounded-lg">
            <i class="bi bi-credit-card me-2 fs-4"></i>
            <div>
                <span class="fw-bold">Metode Pembayaran</span><br />
                <input type="text" id="pembayaranInput" class="text-muted truncate form-control-plaintext" disabled
                    placeholder="Pilih metode pembayaran belanja kamu!" style="cursor: pointer">
                <small class="text-muted"></small>
            </div>
            <span class="ms-auto"><i class="bi bi-chevron-right text-muted fs-5"></i></span>
        </a>

        <!-- Payment Summary -->
        <div class="p-3 border rounded mb-4 border rounded-lg">
            <h5 class="fw-bold text-primary mb-3">Rincian Pembayaran</h5>
            <div class="d-flex justify-content-between">
                <span>Total Harga ({{ $_GET['qty'] }} barang)</span>
                <span>Rp {{ number_format($subVarian->value('harga_jual') * $_GET['qty'], 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Total Diskon</span>
                <span>Rp 0</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Total Ongkos Kirim</span>
                <span>Rp 0</span>
            </div>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total Tagihan</span>
                <span class="totalPrice">Rp
                    {{ number_format($subVarian->value('harga_jual') * $_GET['qty'], 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Pay Button -->
        <div class="text-center">
            {{-- <a href="{{ route('user.payments.waiting') }}" class="btn btn-primary w-100 py-2 fw-light rounded-lg"> --}}
            <a onclick="submitForm()" class="btn btn-primary w-100 py-2 fw-light rounded-lg">
                Bayar Sekarang
            </a>
        </div>
    </div>
@else
    <script>
        window.location.href = "{{ url('404') }}";
    </script>
@endif


{{-- modal diskon --}}
<x-user-modal-bottom title="Pilih Voucher" id="voucherModal">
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


{{-- Metode pembayaran --}}
<x-user-modal-bottom title="Metode Pembayaran" id="paymentModal">
    <!-- Body Content -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input type="radio" id="paypal" name="payment_method" value="paypal"
                class="form-check-input me-2">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Paypal_2014_logo.png" alt="PayPal"
                class="payment-logo rounded-lg me-2" style="object-fit: cover;">
            <div>
                <span class="fw-bold namaBank">PayPal</span><br>
                <small class="text-muted nomorBank">366-287-***</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Visa -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input type="radio" id="visa" name="payment_method" value="visa"
                class="form-check-input me-2">
            <img src="https://i.ibb.co.com/jkTkWDG/58482363cef1014c0b5e49c1.png" alt="PayPal"
                class="payment-logo rounded-lg me-2" />
            <div>
                <span class="fw-bold namaBank">Visa</span><br>
                <small class="text-muted nomorBank">3333-58-****</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Dana -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input type="radio" id="dana" name="payment_method" value="dana"
                class="form-check-input me-2">
            <img src="https://i.pinimg.com/originals/2b/1f/11/2b1f11dec29fe28b5137b46fffa0b25f.png" alt="PayPal"
                class="payment-logo rounded-lg me-2" />
            <div>
                <span class="fw-bold namaBank">Dana</span><br>
                <small class="text-muted nomorBank">{{ Auth::user()->phone }}</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Gopay -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input type="radio" id="gopay" name="payment_method" value="gopay"
                class="form-check-input me-2">
            <img src="https://static.vecteezy.com/system/resources/thumbnails/028/766/371/small_2x/gopay-payment-icon-symbol-free-png.png"
                alt="PayPal" class="payment-logo rounded-lg me-2" />
            <div>
                <span class="fw-bold namaBank">Gopay</span><br>
                <small class="text-muted nomorBank">{{ Auth::user()->phone }}</small>
            </div>
        </div>
    </div>

    <!-- Payment Option: Gopay -->
    <div class="payment-option d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <input type="radio" id="cod" name="payment_method" value="cod"
                class="form-check-input me-2">
            <img src="https://cdn-icons-png.flaticon.com/512/9198/9198191.png" alt="COD"
                class="payment-logo rounded-lg me-2" />
            <div>
                <span class="fw-bold namaBank">Cash On Delivery (COD)</span><br>
                <small class="text-muted nomorBank">Bayar di tempat</small>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="mt-4">
        <button type="submit" onclick="buttonPembayaran()" class="btn btn-success rounded-lg w-100"
            data-bs-dismiss="modal" aria-label="Close">Pilih</button>
    </div>

</x-user-modal-bottom>

{{-- Modal Catatan --}}
<x-user-modal-bottom title="Masukan Catatan" id="noteModal">
    <!-- Body Content -->
    <div class="mb-3">
        <textarea class="form-control" id="catatanModal" name="note" rows="4" maxlength="275"
            placeholder="Pastikan tidak ada data pribadi, ya." oninput="updateCharacterCount()"></textarea>
        <small class="text-muted" id="charCount">275 karakter tersisa</small>
    </div>
    <div class="mt-3">
        <button type="button" onclick="buttonCatatan()" class="btn btn-primary rounded-lg w-100"
            data-bs-dismiss="modal" aria-label="Close">Simpan</button>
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
        const totalPriceElement = document.querySelector('.totalPrice');
        const totalPrice = totalPriceElement ? totalPriceElement.textContent.replace(/[^0-9]/g, '') :
            '0';

        const data = {
            // Order
            user_id: "{{ Auth::user()->id }}",
            catatan: document.getElementById('catatan').value || 'tidak ada catatan',
            total_price: totalPrice, // Dynamic total price
            discount_price: null,
            final_price: totalPrice, // Assuming no discount applied
            payment_method: document.getElementById('pembayaranInput').value,
            status: 'm_konfirmasi',
            shipping_method: 'JNT Express',
            type: 'online',
            // Order item
            subvariant_id: `{{ $_GET['subVariant'] }}`,
            product_name: `{{ $produk->value('nama') }}`,
            variant_name: `{{ $varian->value('nama') }}`,
            subVariant_name: `{{ $subVarian->value('nama') }}`,
            qty: `{{ $_GET['qty'] }}`,
            price: `{{ $subVarian->value('harga_jual') }}`,
            total: totalPrice, // Dynamic total price
        };

        console.log(data);

        fetch(`{{ url('checkout/post') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data),
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(responseData => {
                // Menampilkan notifikasi terlebih dahulu
                Toastify({
                    text: "Pembayaran berhasil!",
                    duration: 3000,
                    close: true,
                    gravity: "top", // "top" or "bottom"
                    position: 'right', // "left", "center" or "right"
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();

                // Mengalihkan halaman setelah delay sesuai durasi notifikasi
                setTimeout(() => {
                    window.location.href = `{{ url('transactions/') }}`;
                }, 1000); // 3000 ms = 3 detik

            })
            .catch(error => {
                Toastify({
                    text: "Terjadi kesalahan saat memproses pembayaran.",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: 'right',
                    backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)",
                }).showToast();
            });
    }
</script>
@endpush
