<div class="card single-product-card m-1 shadow-sm rounded">
    <a class="product-thumbnail d-block" href="{{ $link }}">
        <img
            class="bg-cover rounded-top"
            src="{{ $imageUrl }}"
            alt="foto produk"
            style="height: 180px; object-fit: cover; width: 100%"
        />
    </a>
    <div class="p-3">
        <a
            class="product-title d-block text-truncate fs-6 text-dark fw-bold"
            href="{{ $link }}"
        >
            {{ $title }}
        </a>
        <p class="sale-price text-danger fw-bold fs-6 my-1">
            Rp{{ number_format($salePrice, 2, ",", ".") }}
            <span
                class="text-muted text-decoration-line-through"
                style="font-size: 12px"
                >Rp{{ number_format($originalPrice, 2, ",", ".") }}</span
            >
        </p>
        <div class="d-flex align-items-center gap-1">
            <img
                src="{{ asset('affan/icons/star-circle.svg') }}"
                alt="Star"
                style="width: 18px"
            />
            <span class="fs-6 text-muted">
                {{ number_format($rating, 1) }}
                <small>({{ $ratingCount }})</small>
            </span>
        </div>
    </div>
</div>
