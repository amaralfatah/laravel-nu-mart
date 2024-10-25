@extends('user.layouts.app')
@section('title', 'Dashboard')
@push('styles')
    <style>
        .nav-tabs {
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            /* Firefox */
        }

        .nav-tabs::-webkit-scrollbar {
            display: none;
            /* Safari dan Chrome */
        }
    </style>
    @endpush @push('head-scripts')
    @endpush @section('content')

    <div class="header-area container">
        <div class="container">
            <!-- Header Content -->
            <div class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
                <!-- Search Input -->
                <div class="input-group flex-grow-1">
                    <span class="input-group-text border-end-0 bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari" />
                </div>

                <!-- Icon Group -->
                <div class="d-flex align-items-center ms-3">
                    <a href="{{ route('user.notifications') }}" class="bi bi-bell text-dark"></a>
                    <a href="{{ route('user.favorites') }}" class="bi bi-heart text-dark ms-3"></a>
                    <a href="{{ route('user.carts') }}">
                        <i class="bi bi-cart text-dark ms-3"></i>
                    </a>
                </div>
            </div>
            <!-- # Header End-->
        </div>
    </div>

    <div class="page-content-wrapper">
        <div class="container bg-white">
            <!-- Category Section -->
            <div class="d-flex flex-column pt-4">
                <h4 class="fs-6 fw-bold">Koleksi</h4>
                <div class="overflow-auto mt-3"
                    style="white-space: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none;">
                    <div class="d-inline-flex ">
                        <!-- Item 1 - Fashion -->
                        @php
                            $categories = \App\Models\Admingudang\koleksiModel::all();
                        @endphp
                        @foreach ($categories as $categoryItem)
                            <a href="{{ route('user.collections.show', ['slug' => $categoryItem->slug]) }}"
                                class="mx-2 text-center">
                                <div class="d-flex justify-content-center align-items-center rounded-lg bg-soft-green"
                                    style="width: 55px; height: 55px;">
                                    <img src="http://127.0.0.1:8000/sneat/assets/img/avatars/{{ $categoryItem->icon }}"
                                        alt="{{ $categoryItem->icon }}" class="rounded" width="35px">
                                </div>
                                <span class="mt-1 text-muted" style="font-size: 12px;">{{ $categoryItem->nama }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Carousel Section -->
            <div id="carouselExampleIndicators" class="carousel slide mt-3" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner rounded-lg shadow-sm">
                    <div class="carousel-item active">
                        <a href="{{ route('user.promos') }}">
                            <img src="{{ asset('affan/img/bg-img/4.jpg') }}" class="d-block w-100" alt="Promo 1"
                                style="max-height: 150px; object-fit: cover;">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="{{ route('user.promos') }}">
                            <img src="{{ asset('affan/img/bg-img/5.jpg') }}" class="d-block w-100" alt="Promo 2"
                                style="max-height: 150px; object-fit: cover;">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="{{ route('user.promos') }}">
                            <img src="{{ asset('affan/img/bg-img/3.jpg') }}" class="d-block w-100" alt="Promo 3"
                                style="max-height: 150px; object-fit: cover;">
                        </a>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-target="#carouselExampleIndicators"
                    data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-target="#carouselExampleIndicators"
                    data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </button>
            </div>

            <!-- Recommendations Section -->
            <div class="d-flex flex-column mt-4">
                <h5 class="fs-6 fw-bold">Rekomendasi Untukmu</h5>
                <div class="top-products-area mt-3">
                    <div class="row g-3">
                        @php
                            $products = \App\Models\Admingudang\ProdukModel::showData();
                        @endphp
                        @foreach ($products as $productsItem)
                            <div class="col-6 col-sm-6 col-lg-3">
                                <x-user-product-card id="{{ $productsItem->id }}" title="{{ $productsItem->nama }}"
                                    salePrice="{{ $productsItem->variasi[0]->subVariasi[0]->harga_jual }}"
                                    originalPrice="{{ 0 }}" rating="{{ rand(45, 50) / 10 }}"
                                    ratingCount="{{ rand(50, 200) }}"
                                    imageUrl="{{ asset('fotoproduk/' . $productsItem->fotoproduk[0]->nama) }}"
                                    link="{{ route('user.products.show', $productsItem->slug) }}" :isFavorite="true" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- content --}}
            <div class="row mb-4 mt-4">
                <h5 class="fs-6 fw-bold">Info Terbaru</h5>
                <div class="col-12 mt-3">
                    @php
                        $konten = \App\Models\Pengaturan\KontenModel::limit(2)->get();
                    @endphp
                    @forelse($konten as $artikel)
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    @if ($artikel->video_artikel)
                                        @php
                                            $youtubeLink = (new \App\Services\PublicService())->getYouTubeVideoLink(
                                                $artikel->video_artikel,
                                            );
                                        @endphp
                                        <iframe width="100%" height="185" src="{{ $youtubeLink }}"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                        </iframe>
                                    @else
                                        <img src="{{ $artikel->thumbnail ? asset('storage/' . $artikel->thumbnail) : asset('affan/img/bg-img/2.jpg') }}"
                                            class="img-fluid rounded-start w-100" alt="{{ $artikel->judul_artikel }}"
                                            style="height: 180px; object-fit:cover;">
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <p class="card-text text-muted">
                                            <small class="text-muted">
                                                {{ $artikel->kategori }} • {{ $artikel->created_at->format('d M Y') }}
                                            </small>
                                        </p>
                                        <h5 class="card-title">{{ $artikel->judul_artikel }}</h5>
                                        <div class="card-text article-content">
                                            <div class="content-text">
                                                <span class="truncated-text">
                                                    {{ Str::words(strip_tags($artikel->deskripsi), 20, '') }}
                                                </span>
                                                @if (str_word_count(strip_tags($artikel->deskripsi)) > 20)
                                                    <span class="read-more-content">
                                                        {{ substr(strip_tags($artikel->deskripsi), strlen(Str::words(strip_tags($artikel->deskripsi), 20, ''))) }}
                                                    </span>
                                                    <span class="read-more-btn">...baca selengkapnya</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-2">
                                            <span class="badge bg-light-purple px-2"
                                                style="border-radius: 20px; background-color: #f7f3ff; color:#6941C6;">
                                                {{ random_int(50, 200) }} Suka
                                            </span>
                                            <span class="badge bg-light-blue px-2"
                                                style="border-radius: 20px; background-color: #edf2ff; color:#3538CD;">
                                                {{ random_int(20, 100) }} Komentar
                                            </span>
                                            <span class="badge bg-light-red px-2"
                                                style="border-radius: 20px; background-color: #fef3f2; color:#C11574;">
                                                {{ random_int(5, 30) }} Dibagikan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <h4>Tidak ada konten tersedia</h4>
                            <p class="text-muted">Silakan coba lagi nanti</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    @endsection @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>
@endpush
