<!-- Product Reviews Section -->
<div class="product-reviews">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark">Ulasan Pembeli</span>
            <i class="bi bi-star-fill text-warning"></i>
            <span class="text-muted">4.5</span>
        </div>
        <a class="text-primary small fw-bold" href="{{ route('user.buyer-reviews') }}">Lihat Semua</a>
    </div>

    <!-- Review Card -->
    <div class="review-card rounded border p-3">
        <!-- Rating Stars -->
        <div class="stars d-flex mb-3 gap-1">
            <i class="bi bi-star-fill text-warning fs-5"></i>
            <i class="bi bi-star-fill text-warning fs-5"></i>
            <i class="bi bi-star-fill text-warning fs-5"></i>
            <i class="bi bi-star-fill text-warning fs-5"></i>
            <i class="bi bi-star-fill text-warning fs-5"></i>
        </div>

        <!-- Review Content -->
        <div class="review-content mb-3">
            <p class="mb-2">Varian: <span class="fw-medium">Hitam - XL</span></p>
            <p class="mb-0">I have been using ShopSnap for a while now, and I'm impressed with the wide
                range of products available.</p>
        </div>

        <!-- Review Images -->
        <div class="review-images d-flex mb-3 gap-2">
            <img class="img-fluid rounded" src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="User Product Photo"
                width="48">
            <img class="img-fluid rounded" src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="User Product Photo"
                width="48">
            <img class="img-fluid rounded" src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="User Product Photo"
                width="48">
        </div>

        <!-- Review Footer -->
        <div class="review-footer">
            <p class="small text-muted mb-0">Shipon Hossain, 10 Mar 2024</p>
        </div>
    </div>
</div>
