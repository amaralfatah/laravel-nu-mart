@extends('user.layouts.sub-app') @section('title', 'Promo') @push('styles')
@endpush @push('head-scripts') @endpush @section('content')

<x-user-header-main-with-back action="#" backRoute="user.dashboard" />

<div class="mt-5">
    <div class="container bg-white py-1 pb-5">
        <div class="d-flex flex-column mt-2">
            <div class="d-flex flex-column gap-2">
                <img
                    src="{{ asset('affan/img/bg-img/4.jpg') }}"
                    class="d-block w-100 rounded-lg"
                    alt="..."
                    style="max-height: 150px; object-fit: cover"
                />
                <div class="d-flex justify-content-end">
                    <span class="badge rounded-pill bg-pink w-25 text-danger">
                        <i class="bi bi-clock me-1 text-danger"></i>
                        11:10:09
                    </span>
                </div>
            </div>

            <div class="top-products-area mt-4">
                <div class="row g-3">
                    <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <div class="col-6 col-sm-6 col-lg-3">
                        <x-user-product-card
                            title="Nama Produk {{ $i + 1 }}"
                            salePrice="{{ rand(5000, 15000) }}"
                            originalPrice="{{ rand(10000, 20000) }}"
                            rating="{{ rand(45, 50) / 10 }}"
                            ratingCount="{{ rand(50, 200) }}"
                            imageUrl="{{ asset('affan/img/bg-img/p' . rand(1, 5) . '.jpg') }}"
                            link="{{ route('user.product-details') }}"
                        />
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection @push('scripts')
<!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
@endpush
