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

                    @foreach ($data as $dataItem)
                        {{-- @dd($dataItem->product->slug) --}}
                        <div class="col-6 col-lg-3">
                            <x-user-product-card id="produk" title="{{ $dataItem->product->nama }}"
                                salePrice="{{ $dataItem->product->variasi->first()->subVariasi->value('harga_jual') }}"
                                originalPrice="{{ 0 }}" rating="{{ rand(45, 50) / 10 }}"
                                ratingCount="{{ rand(50, 200) }}"
                                imageUrl="{{ asset('fotoproduk/' . $dataItem->product->fotoproduk->first()->nama) }}"
                                link="{{ route('user.products.show', ['slug' => $dataItem->product->slug]) }}" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>


@endsection

@push('scripts')
@endpush
