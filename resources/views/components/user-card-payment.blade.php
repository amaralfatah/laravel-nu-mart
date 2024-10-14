<div class="card custom-card mb-3">
    <!-- Payment Information -->
    <div class="d-flex justify-content-between align-items-center p-3"
        style="background-color: #f9f9f9; border-radius: 12px 12px 0 0;">
        <div class="d-flex align-items-center">
            <i class="bi bi-clock text-success" style="font-size: 1.5rem;"></i>
            <div class="ms-2">
                <span class="fw-bold" style="font-size: 1rem; color: #333;">Bayar sebelum</span>
                <p class="mb-0 text-muted" style="font-size: 0.9rem;">{{ $date }}</p>
            </div>
        </div>
        <span class="badge {{ $badgeClass }}"
            style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">{{ $status }}</span>
    </div>

    <!-- Product Info Card -->
    <div class="p-3">
        <div class="d-flex align-items-center product-info">
            <img src="{{ $image }}" alt="Product Image" class="img-fluid"
                style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
            <div class="ms-3 flex-grow-1 product-details">
                <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">{{ $name }}</h6>
                <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: {{ $variant }}</p>
                <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold" style="color: #333;">Rp
                        {{ number_format($price, 0, ',', '.') }}</span></p>
            </div>
        </div>
    </div>

    <!-- Payment Total and Button -->
    <div class="d-flex justify-content-between align-items-center p-3">
        <div>
            <p class="mb-1 text-muted" style="font-size: 0.9rem;">Total Pembayaran</p>
            <h5 class="mb-0 fw-bold" style="color: #333; font-size: 1.25rem;">Rp
                {{ number_format($total, 0, ',', '.') }}</h5>
        </div>
        <a href="{{ $route }}" class="btn btn-success px-4 py-2"
            style="font-size: 0.9rem; border-radius: 8px; background-color: #28a745; transition: background-color 0.3s;"
            onmouseover="this.style.backgroundColor='#218838'" onmouseout="this.style.backgroundColor='#28a745'">Lihat
            Cara Bayar</a>
    </div>
</div>