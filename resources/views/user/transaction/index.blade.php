@extends('user.layouts.app')
@section('title', 'Transaction')

@push('styles')
    <style>
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .nav-tabs {
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            /* border: 0 !important; */
            /* Firefox */
        }

        .nav-tabs::-webkit-scrollbar {
            display: none;
            /* Safari dan Chrome */
        }

        .nav-link {
            color: #333;
        }

        .nav-link:hover {
            color: #039855;
        }

        .nav-link.active {
            color: #039855 !important;
            /* border: black !important; */
        }
    </style>
@endpush

@section('content')

    <div class="page-content-wrapper">
        <div class="container mb-5 bg-white p-3" style="min-height: 90vh;">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs d-flex mb-4 flex-nowrap overflow-auto">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#tab-belum-bayar">Belum Bayar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-dikemas">Dikemas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-dikirim">Dikirim</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-selesai">Selesai</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-pengembalian">Pengembalian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-dibatalkan">Dibatalkan</a>
                </li>
            </ul>

            <div class="tab-content-wrapper border-0">

                <!-- Tab Content belum bayar -->
                <div class="tab-content active border-0" id="tab-belum-bayar">
                    @php
                        $pendingOrders = $data->filter(function ($dataItem) {
                            return in_array($dataItem->status, ['belum_bayar']);
                        });
                    @endphp

                    @forelse ($pendingOrders as $dataItem)
                        <!-- card item -->
                        <div class="card-product-status mb-3 rounded-lg border">
                            <!-- Payment Information -->
                            <div class="d-flex justify-content-between align-items-center rounded-lg p-3"
                                style="background-color: #f9f9f9;">
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <span class="fw-bold" style="font-size: 1rem; color: #333;">Dikirim sebelum</span>
                                        <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                            {{ \Carbon\Carbon::parse($dataItem->created_at)->addDays(1)->format('d M Y, H:i') }}
                                            WIB
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex flex-row">
                                    <span
                                        class="badge {{ $dataItem->status === 'belum_bayar' ? 'text-danger' : 'text-warning' }}"
                                        style="font-size: 0.85rem;">
                                        {{ $dataItem->status === 'belum_bayar' ? 'Belum Bayar' : 'Menunggu Konfirmasi' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-3">
                                @foreach ($dataItem->orderItem as $orderItemData)
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img class="img-fluid"
                                            src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                            alt="Product Image"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="flex-grow-1 product-details ms-3">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                {{ $orderItemData->product_name }}</h6>
                                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Variant:
                                                {{ $orderItemData->variant_name }}</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">{{ $orderItemData->qty }}x
                                                <span class="fw-bold" style="color: #333;">Rp
                                                    {{ number_format($orderItemData->price, 0, ',', '.') }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Payment Total and Button -->
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-2" style="font-size: 0.9rem;">
                                            {{ $dataItem->payment_method }}
                                        </span>
                                    </div>
                                    <div class="">
                                        <p class="text-muted mb-1 text-right" style="font-size: 12px;">Total Pembayaran</p>
                                        <h5 class="fw-bold fs-6 mb-0 text-right">Rp
                                            {{ number_format($dataItem->final_price, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                </div>

                                @if ($dataItem->status === 'belum_bayar')
                                    <div class="d-flex justify-content-end mt-3">
                                        <a href="{{ $dataItem->payment_url }}" class="btn btn-primary btn-sm">
                                            Bayar Sekarang
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- # card item -->

                    @empty
                        <div class="py-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Belum ada pesanan yang menunggu pembayaran.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tab Content dikemas -->
                <div class="tab-content border-0" id="tab-dikemas">
                    @php
                        $packagingOrders = $data->filter(
                            fn($dataItem) => $dataItem->status == 'dikemas' ||
                                $dataItem->status == 'menunggu_konfirmasi',
                        );
                    @endphp

                    @forelse ($packagingOrders as $dataItem)
                        <!-- card item -->
                        <div class="card-product-status mb-3 rounded-lg border">
                            <!-- Payment Information -->
                            <div class="d-flex justify-content-between align-items-center rounded-lg p-3"
                                style="background-color: #f9f9f9;">
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <span class="fw-bold" style="font-size: 1rem; color: #333;">Dikirim sebelum</span>
                                        <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                            {{ \Carbon\Carbon::now()->addDays(2)->isoFormat('D MMM Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex flex-row">
                                    <span class="badge text-warning"
                                        style="font-size: 0.85rem;">{{ $dataItem->status === 'menunggu_konfirmasi' ? 'Menunggu Konfirmasi' : 'Dikemas' }}</span>
                                </div>
                            </div>

                            <div class="p-3">
                                @foreach ($dataItem->orderItem as $orderItemData)
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img class="img-fluid"
                                            src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                            alt="Product Image"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="flex-grow-1 product-details ms-3">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                {{ $orderItemData->subVarian->variasi->produk->nama }}</h6>
                                            <p class="text-muted mb-1" style="font-size: 0.9rem;">
                                                {{ $orderItemData->subVarian->variasi->nama }} -
                                                {{ $orderItemData->subVarian->nama }}
                                            </p>
                                            <p class="mb-0" style="font-size: 0.9rem;">{{ $orderItemData->qty }}x
                                                <span class="fw-bold" style="color: #333;">Rp
                                                    {{ number_format($orderItemData->subVarian->harga_jual, 0, ',', '.') }}</span>
                                            </p>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Payment Total and Button -->
                                <div class="d-flex justify-content-end align-items-center mt-3">
                                    <div class="">
                                        <p class="text-muted mb-1 text-right" style="font-size: 12px;">Total Pembayaran
                                        </p>
                                        <h5 class="fw-bold fs-6 mb-0 text-right">Rp
                                            {{ number_format($dataItem->final_price, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- # card item -->
                    @empty
                        <div class="py-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Belum ada pesanan yang sedang dikemas.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tab Content dikirim -->
                <div class="tab-content border-0" id="tab-dikirim">
                    @php
                        $packagingOrders = $data->filter(fn($dataItem) => $dataItem->status == 'dikirim');
                    @endphp

                    @forelse ($packagingOrders as $dataItem)
                        <!-- card item -->
                        <div class="card-product-status mb-3 rounded-lg border">
                            <!-- Payment Information -->
                            <div class="d-flex justify-content-between align-items-center rounded-lg p-3"
                                style="background-color: #f9f9f9;">
                                <div class="d-flex align-items-center">

                                    <div class="ms-2">
                                        <span class="fw-bold fs-14px">Terima pesanan sebelum</span>
                                        <p class="text-muted fs-14px mb-0">
                                            {{ \Carbon\Carbon::parse($dataItem->updated_at)->addDays(3)->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex flex-row">
                                    <span class="badge text-info fs-14px">Sedang dikirim</span>

                                </div>
                            </div>
                            <div class="p-3">
                                @foreach ($dataItem->orderItem as $orderItemData)
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img class="img-fluid"
                                            src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                            alt="Product Image"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="flex-grow-1 product-details ms-3">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                            </h6>
                                            <p class="text-muted mb-1" style="font-size: 0.9rem;">
                                                {{ $orderItemData->product_name }}</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format($dataItem->final_price, 0, ',', '.') }}</span></p>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- status pengiriman -->
                                <a class="d-flex justify-content-between align-items-center mt-3"
                                    href="{{ route('user.transactions.track-order') }}">

                                    <i class="bi bi-truck text-primary fs-3"></i>
                                    <span class="text-primary fs-14px">Pesanan telah diterima di Jakarta Utara</span>
                                    <i class="bi bi-chevron-right text-primary fs-5"></i>
                                </a>

                                <!-- Payment Total and Button -->
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex flex-column">
                                        <p class="text-muted mb-1" style="font-size: 12px;">Total Pembayaran</p>
                                        <h5 class="fw-bold mb-0" style="color: #333; font-size: 16px;">Rp
                                            {{ number_format(20000, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                    <form class="d-inline" action="{{ route('user.transactions.update') }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input name="order_id" type="hidden" value="{{ $dataItem->id }}">
                                        <input name="status" type="hidden" value="selesai">
                                        <button class="btn btn-primary" type="submit">
                                            Pesanan Diterima
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- # card item -->
                    @empty
                        <div class="py-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Belum ada pesanan yang sedang dikirim.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tab Content selesai -->
                <div class="tab-content border-0" id="tab-selesai">
                    @php
                        $packagingOrders = $data->filter(fn($dataItem) => $dataItem->status == 'selesai');
                        // dd($packagingOrders);
                    @endphp

                    @forelse ($packagingOrders as $dataItem)
                        <!-- card item -->
                        <div class="card-product-status mb-3 rounded-lg border">
                            <!-- Payment Information -->
                            <div class="d-flex justify-content-between align-items-center rounded-lg p-3"
                                style="background-color: #f9f9f9;">
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <span class="fw-bold fs-14px">Pesanan telah diterima</span>
                                        <p class="text-muted fs-14px mb-0">08 Okt 2024, 10:35 WIB</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-row">
                                    <span class="badge text-primary fs-14px">{{ $dataItem->status }}</span>
                                </div>
                            </div>

                            <div class="p-3">
                                @foreach ($dataItem->orderItem as $orderItemData)
                                    <!-- Product Info Card -->
                                    <a class="d-flex align-items-center product-info"
                                        href="{{ route('user.transactions.order-detail') }}">
                                        <img class="img-fluid"
                                            src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                            alt="Product Image"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="flex-grow-1 product-details ms-3">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                {{ $dataItem->orderItem->first()->product_name }}</h6>
                                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Variant:
                                                {{ $dataItem->orderItem->first()->variant_name }} -
                                                {{ $dataItem->orderItem->first()->subvariant_name }}</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">
                                                {{ $dataItem->orderItem->first()->qty }}x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format($dataItem->orderItem->first()->price, 0, ',', '.') }}</span>
                                            </p>
                                        </div>
                                    </a>
                                @endforeach

                                <!-- Payment Total  -->
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex flex-column">
                                        <p class="text-muted mb-1" style="font-size: 12px;">Total Pembayaran</p>
                                        <h5 class="fw-bold mb-0" style="color: #333; font-size: 16px;">Rp
                                            {{ number_format($dataItem->final_price, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                </div>

                                <!--  Button -->
                                <div class="d-flex justify-content-between align-items-center mt-3 gap-1">
                                    <a class="btn btn-outline-primary"
                                        href="{{ route('user.transactions.return-order') }}">
                                        Ajukan Pengembalian
                                    </a>
                                    <a class="btn btn-primary flex-grow-1" data-bs-toggle="modal"
                                        data-bs-target="#rateModal" href="#">
                                        Beri Penilaian
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- # card item -->
                    @empty
                        <div class="py-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Belum ada pesanan yang selesai.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tab Content pengembalian -->
                <div class="tab-content border-0" id="tab-pengembalian">
                    @php
                        $packagingOrders = $data->filter(fn($dataItem) => $dataItem->status == 'dikembalikan');
                    @endphp

                    @forelse ($packagingOrders as $dataItem)
                        <!-- card item -->
                        <div class="card-product-status mb-3 rounded-lg border">
                            <!-- Payment Information -->
                            <div class="d-flex justify-content-between align-items-center rounded-lg p-3"
                                style="background-color: #f9f9f9;">
                                <div class="d-flex align-items-center">
                                </div>
                                <div class="d-flex flex-row">
                                    <span class="badge text-danger"
                                        style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">
                                        Menunggu Pengembalian Barang
                                    </span>
                                </div>
                            </div>
                            <div class="p-3">
                                @foreach ($dataItem->orderItem as $orderItemData)
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img class="img-fluid"
                                            src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                            alt="Product Image"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="flex-grow-1 product-details ms-3">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                Premium Quality</h6>
                                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Variant: XL</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format($dataItem->final_price, 0, ',', '.') }}</span></p>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Payment Total and Button -->
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <p class="text-muted mb-1" style="font-size: 12px;">Total Pembayaran</p>
                                        <h5 class="fw-bold mb-0" style="color: #333; font-size: 16px;">Rp
                                            {{ number_format($dataItem->final_price, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                    <a class="btn btn-primary"
                                        href="{{ route('user.transactions.return-order-detail') }}">
                                        Rincian Pengembalian
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- # card item -->
                    @empty
                        <div class="py-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Belum ada pesanan yang dikembalikan.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tab Content dibatalkan -->
                <div class="tab-content border-0" id="tab-dibatalkan">
                    @php
                        $packagingOrders = $data->filter(fn($dataItem) => $dataItem->status == 'dibatalkan');
                    @endphp

                    @forelse ($packagingOrders as $dataItem)
                        <!-- card item -->
                        <div class="card-product-status mb-3 rounded-lg border">
                            <!-- Payment Information -->
                            <div class="d-flex justify-content-between align-items-center rounded-lg p-3"
                                style="background-color: #f9f9f9;">
                                <div class="d-flex align-items-center"></div>
                                <div class="d-flex flex-row">
                                    <span class="badge text-danger"
                                        style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">
                                        Dibatalkan
                                    </span>
                                </div>
                            </div>

                            <div class="p-3">
                                <!-- Product Info Card -->
                                <div class="d-flex align-items-center product-info">
                                    <img class="img-fluid"
                                        src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                        alt="Product Image"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                    <div class="flex-grow-1 product-details ms-3">
                                        <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                            Premium Quality</h6>
                                        <p class="text-muted mb-1" style="font-size: 0.9rem;">Variant: XL</p>
                                        <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                style="color: #333;">Rp
                                                {{ number_format($dataItem->final_price, 0, ',', '.') }}</span></p>
                                    </div>
                                </div>

                                <!-- Payment Total and Button -->
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <p class="text-muted mb-1" style="font-size: 12px;">Total Pembayaran</p>
                                        <h5 class="fw-bold mb-0" style="color: #333; font-size: 16px;">Rp
                                            {{ number_format($dataItem->final_price, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- # card item -->
                    @empty
                        <div class="py-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Belum ada pesanan yang dibatalkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
    </div>

    <x-user-modal-bottom id="cancelModal" title="Batalkan Pesanan">
        <p>Anda yakin akan membatalkan pesanan ini?</p>
        <hr />

        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-outline-secondary me-2" data-bs-dismiss="modal" type="button">Tidak</button>
            <button class="btn btn-danger" type="button">Ya, Batalkan</button>
        </div>
    </x-user-modal-bottom>

    <x-user-modal-bottom id="rateModal" title="Beri Penilaian">
        <div class="p-3 text-center">
            <h5>Bagaimana pesanan Anda?</h5>
            <p class="text-muted">Mohon berikan penilaian Anda terhadap pesanan ini</p>

            <!-- Bintang Penilaian -->
            <div class="d-flex justify-content-center mb-3 gap-2" id="ratingStars">
                <span class="star" onclick="setRating(1)">&#9733;</span>
                <span class="star" onclick="setRating(2)">&#9733;</span>
                <span class="star" onclick="setRating(3)">&#9733;</span>
                <span class="star" onclick="setRating(4)">&#9733;</span>
                <span class="star" onclick="setRating(5)">&#9733;</span>
            </div>

            <!-- Textarea Penilaian -->
            <textarea class="form-control mb-3" style="border-radius: 10px; border-color: #e0e0e0;"
                placeholder="Tuliskan penilaian Anda" rows="3"></textarea>

            <!-- Tambah Foto dan Video -->
            <div class="mb-3">
                <button class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center mb-2">
                    <i class="bi bi-camera-video-fill me-2" style="color: #32CD32;"></i> Tambah Video
                </button>
                <button class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center">
                    <i class="bi bi-image-fill me-2" style="color: #32CD32;"></i> Tambah Foto
                </button>
            </div>

            <!-- Tombol Kirim -->
            <button class="btn btn-primary w-100">Kirim</button>
        </div>

        <!-- Script untuk mengatur bintang -->
        <script>
            function setRating(rating) {
                const stars = document.querySelectorAll('#ratingStars .star');
                stars.forEach((star, index) => {
                    star.style.color = index < rating ? '#FFA500' : '#ccc';
                });
            }
        </script>

        <!-- CSS Inline untuk mengatur gaya -->
        <style>
            .star {
                font-size: 2rem;
                color: #ccc;
                cursor: pointer;
                transition: color 0.2s;
            }

            .star:hover {
                color: #FFA500;
            }
        </style>
    </x-user-modal-bottom>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script>
        $(document).ready(function() {
            $('.nav-tabs .nav-link').on('click', function(e) {
                e.preventDefault();

                // Hapus class active dari semua tab dan konten
                $('.nav-tabs .nav-link').removeClass('active');
                $('.tab-content').removeClass('active');

                // Tambah class active ke tab yang diklik dan kontennya
                $(this).addClass('active');

                $($(this).attr('href')).addClass('active');
            });


        });
    </script>
@endpush
