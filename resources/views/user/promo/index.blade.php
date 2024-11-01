@extends('user.layouts.sub-app') @section('title', 'Promo') @push('styles')
@endpush @push('head-scripts')
@endpush @section('content')

<x-user-header-main-with-back href="{{ route('user.dashboard') }}" action="#" />

<div class="mt-5">
    <div class="container bg-white py-1 pb-5">
        <div class="d-flex flex-column mt-2">
            <div class="d-flex flex-column gap-2">
                <img class="d-block w-100 rounded-lg" src="{{ asset('affan/img/bg-img/4.jpg') }}" alt="..."
                    style="max-height: 150px; object-fit: cover" />
                <div class="d-flex justify-content-end">
                    <span class="badge rounded-pill bg-pink w-25 text-danger">
                        <i class="bi bi-clock text-danger me-1"></i>
                        11:10:09
                    </span>
                </div>
            </div>

            <div class="top-products-area mt-4">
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
    </div>
</div>

@endsection @push('scripts')
<!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
@endpush
