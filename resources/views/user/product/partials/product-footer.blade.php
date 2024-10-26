<!-- Footer -->
<div class="footer-nav-area container" id="footerNav" style="height: 64px">
    <div class="container">
        <div class="footer-nav position-relative d-flex justify-content-center align-items-center">
            <div class="d-flex justify-content-between align-items-center container gap-2">
                <!-- Tombol Chat -->
                <a class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                    style="width: 40px; height: 40px">
                    <img src="{{ asset('affan/icons/message-square.svg') }}" alt="Chat Icon" />
                </a>

                <!-- Tombol Keranjang -->
                <a class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                    data-bs-toggle="modal" data-bs-target="#productModal" href="#"
                    style="width: 40px; height: 40px">
                    <img src="{{ asset('affan/icons/shopping-cart.svg') }}" alt="Cart Icon" />
                </a>
                <!-- Tombol Beli Langsung -->
                <a class="btn btn-primary flex-grow-1 h-100" data-bs-toggle="modal" data-bs-target="#productModal"
                    href="#">
                    Beli Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
