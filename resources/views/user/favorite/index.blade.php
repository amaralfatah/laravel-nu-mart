@extends('user.layouts.sub-app') @section('title', 'Detail Produk')
@push('styles')
@endpush
@push('head-scripts')
@endpush

@section('content')

    <x-user-header-main-with-back action="#" href="{{ route('user.dashboard') }}" />

    <div class="page-content-wrapper">
        <div class="container bg-white py-1 pb-5">


            <!-- Recommended Products -->
            <div class="mt-4">
                <span class="fw-bold fs-5">Wishlist</span>
                <div class="row g-2 mt-3">
                    <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <div class="col-6 col-lg-3">
                        <x-user-product-card id="{{ 'produk' . $i }}" title="Nama Produk {{ $i + 1 }}"
                            salePrice="{{ rand(5000, 15000) }}" originalPrice="{{ rand(10000, 20000) }}"
                            rating="{{ rand(45, 50) / 10 }}" ratingCount="{{ rand(50, 200) }}"
                            imageUrl="{{ asset('affan/img/bg-img/p' . rand(1, 6) . '.jpg') }}"
                            link="{{ route('user.products.show') }}" :isFavorite="true" />


                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

    </div>


@endsection

@push('scripts')
@endpush
