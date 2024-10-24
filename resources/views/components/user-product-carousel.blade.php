<div
    id="carouselExampleIndicators"
    class="carousel slide mt-3"
    data-bs-ride="carousel"
>
    <ol class="carousel-indicators">
        @foreach($images as $index => $image)
        <li
            data-bs-target="#carouselExampleIndicators"
            data-bs-slide-to="{{ $index }}"
            class="{{ $loop->first ? 'active' : '' }}"
        ></li>
        @endforeach
    </ol>
    <div class="carousel-inner">
        @foreach($images as $index => $image)
        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
            <img
                src="{{ asset($image) }}"
                class="d-block w-100 rounded-lg shadow"
                alt="Promotional Image"
                style="max-height: 400px; object-fit: cover"
            />
        </div>
        @endforeach
    </div>
    <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleIndicators"
        data-bs-slide="prev"
    >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleIndicators"
        data-bs-slide="next"
    >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
