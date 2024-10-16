<div class="card single-product-card shadow-sm rounded position-relative" id="product-{{ $id }}"
    style="margin: 4px">
    <div class="product-thumbnail d-block position-relative">
        <img class="bg-cover rounded-top" src="{{ $imageUrl }}" alt="Foto Produk"
            style="height: 180px; object-fit: cover; width: 100%;" />
        <!-- Icon Love di Atas Gambar -->
        <button class="btn p-0 border-0 position-absolute top-0 end-0 m-2" style="z-index: 10;"
            onclick="toggleFavorite(this)">
            <i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }} fs-3 text-danger"></i>
        </button>
    </div>
    <div class="p-3">
        <a class="product-title d-block text-truncate fs-6 text-dark fw-bold" href="{{ $link }}">
            {{ $title }}
        </a>
        <p class="sale-price text-danger fw-bold fs-6 my-1">
            Rp{{ number_format($salePrice, 2, ',', '.') }}
            <span class="text-muted text-decoration-line-through fs-6">
                Rp{{ number_format($originalPrice, 2, ',', '.') }}
            </span>
        </p>
        <div class="d-flex align-items-center gap-1">
            <img src="{{ asset('affan/icons/star-circle.svg') }}" alt="Star" style="width: 18px;" />
            <span class="fs-6 text-muted">
                {{ number_format($rating, 1) }}
                <small>({{ $ratingCount }})</small>
            </span>
        </div>
    </div>
</div>


<script>
    function toggleFavorite(button) {
        const icon = button.querySelector('i');
        // Check if the heart is currently filled or not
        const isFavorite = icon.classList.contains('bi-heart-fill');

        // Toggle between 'bi-heart' and 'bi-heart-fill'
        if (isFavorite) {
            icon.classList.remove('bi-heart-fill');
            icon.classList.add('bi-heart');
        } else {
            icon.classList.remove('bi-heart');
            icon.classList.add('bi-heart-fill');
        }

        // Optional: AJAX request to update the server about the favorite status
        /*
        fetch('/toggle-favorite', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId, // Pass the product ID if needed
                is_favorite: !isFavorite // Send the opposite value
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Success:', data);
        })
        .catch((error) => {
            console.error('Error:', error);
        });
        */
    }
</script>
