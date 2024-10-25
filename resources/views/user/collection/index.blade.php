@extends('user.layouts.sub-app') @section('title', 'Koleksi') @push('styles')
<link href="{{ asset('affan/css/custom.css') }}" rel="stylesheet" />
@endpush @push('head-scripts')
@endpush @section('content')

<x-user-header-main-with-back href="{{ route('user.dashboard') }}" action="#" />

@php
    // dd($data);
@endphp
<div class="mt-5">
    <div class="custom-container container">
        <div class="d-flex flex-column mt-2">
            <h5 class="fs-5 mb-3">Koleksi {{ $data->first()->nama }}</h5>
            @if ($data->isNotEmpty())
                <div class="row">
                    @foreach ($data as $koleksi)
                        @forelse ($koleksi->product as $produk)
                            <div class="col-6 col-sm-6 col-lg-3 mb-4">
                                <x-user-product-card id="{{ $produk->id }}" title="{{ $produk->nama }}"
                                    salePrice="{{ $produk->variasi[0]->subVariasi[0]->harga_jual ?? 0 }}"
                                    originalPrice="0" rating="{{ number_format(rand(45, 50) / 10, 1) }}"
                                    ratingCount="{{ rand(50, 200) }}"
                                    imageUrl="{{ asset('fotoproduk/' . ($produk->fotoproduk[0]->nama ?? 'default.jpg')) }}"
                                    link="{{ route('user.products.show', $produk->slug) }}" :isFavorite="true" />
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info">Tidak ada produk tersedia.</div>
                            </div>
                        @endforelse
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
<div class="w-100 h-100 bg-pink"></div>
@endsection @push('scripts')
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@endpush
