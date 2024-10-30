<!-- Footer -->
<div class="footer-nav-area container" id="footerNav" style="height: 64px">
    <div class="container">
        <div class="footer-nav position-relative d-flex justify-content-center align-items-center">
            <div class="d-flex justify-content-between align-items-center container gap-2">
                <!-- Tombol Chat -->
                <a onclick="favorite(this)" href="javascript:void(0)"
                    class="d-flex flex-column justify-content-center align-items-center bg-soft-green"
                    style="width: 40px; height: 40px;  color: green">
                    @php
                        $isFavorite = auth()->check() && $dataItem->favorite->contains('user_id', Auth::user()->id);
                    @endphp
                    <i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }} fs-5 bg-soft-green"></i>

                    <input type="text" hidden id="favorite" value="{{ $dataItem->id }}">
                    {{-- <img src="{{ asset('affan/icons/message-square.svg') }}" alt="Chat Icon" /> --}}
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


<script>
    function favorite(button) {
        const icon = button.querySelector('i');
        const isFavorite = icon.classList.contains('bi-heart-fill');
        var data = {
            'user_id': @json(Auth::check() ? Auth::user()->id : null),
            'product_id': document.getElementById('favorite').value,
        }

        if (data.user_id == null) {
            Toastify({
                text: "Silahkan login terlebih dahulu!",
                duration: 3000,
                close: false,
                gravity: "top",
                position: 'center',
                backgroundColor: "#dc3545", // Red color
                style: {
                    fontSize: '16px',
                    fontFamily: 'inherit',
                    borderRadius: '0.5rem',
                    maxWidth: '90vw',
                    margin: '0.5rem auto',
                    display: 'flex',
                    justifyContent: 'center',
                    alignItems: 'center',
                    minWidth: window.innerWidth >= 576 ? '250px' : '90vw'
                }
            }).showToast();
            setTimeout(() => {
                window.location.href = `{{ url('/login') }}`;
            }, 1000);
            return;
        }

        if (isFavorite) {
            fetch(`{{ url('/favorites') }}/${document.getElementById('favorite').value}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
            }).then(response => response.json()).then(data => {
                icon.classList.remove('bi-heart-fill');
                icon.classList.add('bi-heart');
                Toastify({
                    text: "Produk dihapus dari whishlist!",
                    duration: 3000,
                    close: false,
                    gravity: "top",
                    position: 'center',
                    backgroundColor: "#dc3545", // Red color
                    style: {
                        fontSize: '16px',
                        fontFamily: 'inherit',
                        borderRadius: '0.5rem',
                        maxWidth: '90vw',
                        margin: '0.5rem auto',
                        display: 'flex',
                        justifyContent: 'center',
                        alignItems: 'center',
                        minWidth: window.innerWidth >= 576 ? '250px' : '90vw'
                    }
                }).showToast();
            });
        } else {
            fetch(`{{ url('/favorites') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data),
            }).then(response => response.json()).then(data => {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
                Toastify({
                    text: "Produk ditambahkan ke whishlist!",
                    duration: 3000,
                    close: false,
                    gravity: "top",
                    position: 'center',
                    backgroundColor: "#28a745", // Green color
                    style: {
                        fontSize: '16px',
                        fontFamily: 'inherit',
                        borderRadius: '0.5rem',
                        maxWidth: '90vw',
                        margin: '0.5rem auto',
                        display: 'flex',
                        justifyContent: 'center',
                        alignItems: 'center',
                        minWidth: window.innerWidth >= 576 ? '250px' : '90vw'
                    }
                }).showToast();
            });
        }
    }
</script>
