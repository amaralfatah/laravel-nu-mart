<div class="col-6 col-sm-4 col-lg-3">
    <div class="card single-product-card">
        <a class="product-thumbnail d-block" href="{{ $link }}">
            <img class="bg-cover" src="{{ $imageUrl }}" alt="foto produk" />
            <div class="pt-1 px-3 pb-3">
                <a
                    class="product-title d-block text-truncate fs-6"
                    href="{{ $link }}"
                >
                    {{ $title }}
                </a>
                <p class="sale-price fs-6">
                    Rp{{ number_format($salePrice, 2, ",", ".") }}
                    <span style="font-size: 14px"
                        >Rp{{
                            number_format($originalPrice, 2, ",", ".")
                        }}</span
                    >
                </p>
                <div class="d-flex flex-row gap-1">
                    <img
                        src="{{ asset('affan/icons/star-circle.svg') }}"
                        alt="Star"
                        style="width: 24px"
                    />
                    <span class="fs-6">
                        {{ number_format($rating, 1) }}
                        <span>({{ $ratingCount }})</span>
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>
