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
                    <i class="bi bi-bell text-dark"></i>
                    <i class="bi bi-heart text-dark ms-3"></i>
                    <a href="{{ route('user.carts') }}">
                        <i class="bi bi-cart text-dark ms-3"></i>
                    </a>
                </div>
            </div>
            <!-- # Header End-->
        </div>
    </div>

    <div class="page-content-wrapper">
        <div class="container bg-white p-3 mb-5" style="min-height: 90vh;">
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs mb-4 d-flex flex-nowrap overflow-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#tab-belum-bayar" data-toggle="tab">Belum Bayar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#tab-dikemas" data-toggle="tab">Dikemas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#tab-dikirim" data-toggle="tab">Dikirim</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#tab-selesai" data-toggle="tab">Selesai</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#tab-pengembalian" data-toggle="tab">Pengembalian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#tab-dibatalkan" data-toggle="tab">Dibatalkan</a>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content-wrapper border-0">
                {{-- belum bayar --}}
                {{-- <div id="tab-belum-bayar" class="tab-content border-0 active">

                    <!-- card item -->
                    <div class="card-product-status rounded-lg border mb-3">
                        <!-- Payment Information -->
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                            style="background-color: #f9f9f9;">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock text-success" style="font-size: 1.5rem;"></i>
                                <div class="ms-2">
                                    <span class="fw-bold" style="font-size: 1rem; color: #333;">Bayar sebelum</span>
                                    <p class="mb-0 text-muted" style="font-size: 0.9rem;">08 Okt 2024, 10:35 WIB</p>
                                </div>
                            </div>
                            <div class="d-flex flex-row">
                                <span class="badge text-danger"
                                    style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">Belum
                                    Bayar</span>
                                <div class="dropdown">
                                    <i class="bi bi-three-dots-vertical more-options" id="moreOptionsDropdown"
                                        data-bs-toggle="dropdown"></i>
                                    <ul class="dropdown-menu dropdown-menu-end"
                                        aria-labelledby="moreOptionsDropdown">
                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                data-bs-target="#cancelModal">
                                                <i class="bi bi-trash-fill me-2"></i>Batalkan Transaksi</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                        <div class="p-3">
                            <!-- Product Info Card -->
                            <div class="d-flex align-items-center product-info">
                                <img src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="Product Image"
                                    class="img-fluid"
                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                <div class="ms-3 flex-grow-1 product-details">
                                    <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                        Premium
                                        Quality</h6>
                                    <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                                    <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                            style="color: #333;">Rp
                                            {{ number_format(70550, 0, ',', '.') }}</span></p>
                                </div>
                            </div>

                            <!-- Payment Total and Button -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <p class="mb-1 text-muted" style="font-size: 12px;">Total Pembayaran</p>
                                    <h5 class="mb-0 fw-bold" style="color: #333; font-size: 16px;">Rp
                                        {{ number_format(20000, 0, ',', '.') }}
                                    </h5>
                                </div>
                                <a href="#" class="btn btn-primary">Lihat
                                    Cara Bayar</a>
                            </div>
                        </div>


                    </div>
                    <!-- # card item -->

                </div> --}}
                @foreach ($data as $dataItem)
                    @if ($dataItem->status == 'm_konfirmasi')
                        {{-- @dd($dataItem); --}}
                        {{-- dikemas --}}
                        <div id="tab-dikemas" class="tab-content border-0 ">
                            <!-- card item -->
                            <div class="card-product-status rounded-lg border mb-3">
                                <!-- Payment Information -->
                                <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                                    style="background-color: #f9f9f9;">
                                    <div class="d-flex align-items-center">

                                        <div class="ms-2">
                                            <span class="fw-bold" style="font-size: 1rem; color: #333;">Dikirim
                                                sebelum</span>
                                            <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                                                {{ \Carbon\Carbon::now()->addDays(2)->isoFormat('D MMM Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row">
                                        <span class="badge text-warning" style="font-size: 0.85rem;">Sedang
                                            dikemas</span>
                                    </div>
                                </div>
                                <div class="p-3">
                                    @foreach ($dataItem->orderItem as $orderItemData)
                                        {{-- @dd($orderItemData); --}}
                                        <!-- Product Info Card -->
                                        <div class="d-flex align-items-center product-info">
                                            <img src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                                alt="Product Image" class="img-fluid"
                                                style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                            <div class="ms-3 flex-grow-1 product-details">
                                                <h6 class="mb-1"
                                                    style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                    {{ $orderItemData->subVarian->variasi->produk->nama }}</h6>
                                                <p class="mb-1 text-muted" style="font-size: 0.9rem;">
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
                                            <p class="text-right mb-1 text-muted" style="font-size: 12px;">Total
                                                Pembayaran
                                            </p>
                                            <h5 class="text-right mb-0 fw-bold fs-6">Rp
                                                {{ number_format($dataItem->final_price, 0, ',', '.') }}
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- # card item -->
                        </div>
                    @elseif ($dataItem->status == 'diproses')
                        {{-- dikemas --}}
                        <div id="tab-dikemas" class="tab-content border-0 ">
                            <!-- card item -->
                            <div class="card-product-status rounded-lg border mb-3">
                                <!-- Payment Information -->
                                <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                                    style="background-color: #f9f9f9;">
                                    <div class="d-flex align-items-center">

                                        <div class="ms-2">
                                            <span class="fw-bold" style="font-size: 1rem; color: #333;">Dikirim
                                                sebelum</span>
                                            <p class="mb-0 text-muted" style="font-size: 0.9rem;">08 Okt 2024, 10:35 WIB
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row">
                                        <span class="badge text-warning" style="font-size: 0.85rem;">Sedang
                                            dikemas</span>
                                    </div>
                                </div>


                                <div class="p-3">
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img src="{{ asset('affan/img/bg-img/p2.jpg') }}" alt="Product Image"
                                            class="img-fluid"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="ms-3 flex-grow-1 product-details">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                Premium
                                                Quality</h6>
                                            <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format(70550, 0, ',', '.') }}</span></p>
                                        </div>
                                    </div>

                                    <!-- Payment Total and Button -->
                                    <div class="d-flex justify-content-end align-items-center mt-3">
                                        <div class="">
                                            <p class="text-right mb-1 text-muted" style="font-size: 12px;">Total
                                                Pembayaran
                                            </p>
                                            <h5 class="text-right mb-0 fw-bold fs-6">Rp
                                                {{ number_format(20000, 0, ',', '.') }}
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- # card item -->
                        </div>
                    @elseif ($dataItem->status == 'dikirim')
                        {{-- dikirim --}}
                        <div id="tab-dikirim" class="tab-content border-0 ">
                            <!-- card item -->
                            <div class="card-product-status rounded-lg border mb-3">
                                <!-- Payment Information -->
                                <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                                    style="background-color: #f9f9f9;">
                                    <div class="d-flex align-items-center">

                                        <div class="ms-2">
                                            <span class="fw-bold fs-14px">Terima pesanan sebelum</span>
                                            <p class="mb-0 text-muted fs-14px">
                                                {{ \Carbon\Carbon::parse($dataItem->updated_at)->addDays(3)->format('d M Y, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row">
                                        <span class="badge text-info fs-14px">Sedang dikirim</span>

                                    </div>
                                </div>
                                <div class="p-3">
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img src="{{ asset('fotoproduk') }}/{{ $orderItemData->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                            alt="Product Image" class="img-fluid"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="ms-3 flex-grow-1 product-details">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                            </h6>
                                            <p class="mb-1 text-muted" style="font-size: 0.9rem;">
                                                {{ $orderItemData->subVarian->variasi->produk->nama }}</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format($dataItem->final_price, 0, ',', '.') }}</span></p>
                                        </div>
                                    </div>

                                    <!-- status pengiriman -->
                                    <a href="{{ route('user.transactions.track-order') }}"
                                        class="d-flex justify-content-between align-items-center mt-3">

                                        <i class="bi bi-truck text-primary fs-3"></i>
                                        <span class="text-primary fs-14px">Pesanan telah diterima di Jakarta Utara</span>
                                        <i class="bi bi-chevron-right text-primary fs-5"></i>
                                    </a>

                                    <!-- Payment Total and Button -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex flex-column">
                                            <p class="mb-1 text-muted" style="font-size: 12px;">Total Pembayaran</p>
                                            <h5 class="mb-0 fw-bold" style="color: #333; font-size: 16px;">Rp
                                                {{ number_format(20000, 0, ',', '.') }}
                                            </h5>
                                        </div>
                                        <a href="#" class="btn btn-primary">Pesanan Diterima</a>
                                    </div>
                                </div>
                            </div>
                            <!-- # card item -->
                        </div>
                    @elseif ($dataItem->status == 'selesai')
                        {{-- selesai --}}
                        <div id="tab-selesai" class="tab-content border-0 ">
                            <!-- card item -->
                            <div class="card-product-status rounded-lg border mb-3">
                                <!-- Payment Information -->
                                <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                                    style="background-color: #f9f9f9;">
                                    <div class="d-flex align-items-center">

                                        <div class="ms-2">
                                            <span class="fw-bold fs-14px">Pesanan telah diterima</span>
                                            <p class="mb-0 text-muted fs-14px">08 Okt 2024, 10:35 WIB</p>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row">
                                        <span class="badge text-primary fs-14px">Selesai</span>

                                    </div>
                                </div>


                                <div class="p-3">
                                    <!-- Product Info Card -->
                                    <a href="{{ route('user.transactions.order-detail') }}"
                                        class="d-flex align-items-center product-info">
                                        <img src="{{ asset('affan/img/bg-img/p4.jpg') }}" alt="Product Image"
                                            class="img-fluid"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="ms-3 flex-grow-1 product-details">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                Premium
                                                Quality</h6>
                                            <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format(70550, 0, ',', '.') }}</span></p>
                                        </div>
                                    </a>


                                    <!-- Payment Total  -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex flex-column">
                                            <p class="mb-1 text-muted" style="font-size: 12px;">Total Pembayaran</p>
                                            <h5 class="mb-0 fw-bold" style="color: #333; font-size: 16px;">Rp
                                                {{ number_format(20000, 0, ',', '.') }}
                                            </h5>
                                        </div>
                                        <div></div>
                                    </div>

                                    <!--  Button -->
                                    <div class="d-flex justify-content-between align-items-center mt-3 gap-1">
                                        <a href="{{ route('user.transactions.return-order') }}"
                                            class="btn btn-outline-primary">Ajukan
                                            Pengembalian</a>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#rateModal"
                                            class="btn btn-primary flex-grow-1">Beri
                                            Penilaian</a>
                                    </div>
                                </div>
                            </div>
                            <!-- # card item -->
                        </div>
                    @elseif ($dataItem->status == 'dikembalikan')
                        {{-- pengembalian --}}
                        <div id="tab-pengembalian" class="tab-content border-0 ">
                            <!-- card item -->
                            <div class="card-product-status rounded-lg border mb-3">
                                <!-- Payment Information -->
                                <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                                    style="background-color: #f9f9f9;">
                                    <div class="d-flex align-items-center">
                                    </div>
                                    <div class="d-flex flex-row">
                                        <span class="badge text-danger"
                                            style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">Menunggu
                                            Pengembalian Barang</span>
                                        {{-- <span class="badge text-secondary"
                                    style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">Ditolak</span> --}}
                                    </div>
                                </div>


                                <div class="p-3">
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="Product Image"
                                            class="img-fluid"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="ms-3 flex-grow-1 product-details">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                Premium
                                                Quality</h6>
                                            <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format(70550, 0, ',', '.') }}</span></p>
                                        </div>
                                    </div>

                                    <!-- Payment Total and Button -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            <p class="mb-1 text-muted" style="font-size: 12px;">Total Pembayaran</p>
                                            <h5 class="mb-0 fw-bold" style="color: #333; font-size: 16px;">Rp
                                                {{ number_format(20000, 0, ',', '.') }}
                                            </h5>
                                        </div>
                                        <a href="{{ route('user.transactions.return-order-detail') }}"
                                            class="btn btn-primary">Rincian Pengembalian</a>
                                    </div>
                                </div>


                            </div>
                            <!-- # card item -->
                        </div>
                    @elseif ($dataItem->status == 'dibatalkan')
                        {{-- dibatalkan --}}
                        <div id="tab-dibatalkan" class="tab-content border-0 ">
                            <!-- card item -->
                            <div class="card-product-status rounded-lg border mb-3">
                                <!-- Payment Information -->
                                <div class="d-flex justify-content-between align-items-center p-3 rounded-lg"
                                    style="background-color: #f9f9f9;">
                                    <div class="d-flex align-items-center"></div>
                                    <div class="d-flex flex-row">
                                        <span class="badge text-danger"
                                            style="font-size: 0.85rem; border-radius: 12px; padding: 5px 10px;">Dibatalkan</span>
                                    </div>
                                </div>


                                <div class="p-3">
                                    <!-- Product Info Card -->
                                    <div class="d-flex align-items-center product-info">
                                        <img src="{{ asset('affan/img/bg-img/p1.jpg') }}" alt="Product Image"
                                            class="img-fluid"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        <div class="ms-3 flex-grow-1 product-details">
                                            <h6 class="mb-1" style="font-size: 1.1rem; color: #333; font-weight: 600;">
                                                Premium
                                                Quality</h6>
                                            <p class="mb-1 text-muted" style="font-size: 0.9rem;">Variant: XL</p>
                                            <p class="mb-0" style="font-size: 0.9rem;">1x <span class="fw-bold"
                                                    style="color: #333;">Rp
                                                    {{ number_format(70550, 0, ',', '.') }}</span></p>
                                        </div>
                                    </div>

                                    <!-- Payment Total and Button -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            <p class="mb-1 text-muted" style="font-size: 12px;">Total Pembayaran</p>
                                            <h5 class="mb-0 fw-bold" style="color: #333; font-size: 16px;">Rp
                                                {{ number_format(20000, 0, ',', '.') }}
                                            </h5>
                                        </div>
                                        <div></div>
                                    </div>
                                </div>


                            </div>
                            <!-- # card item -->
                        </div>
                    @endif
                @endforeach
            </div>

        </div>
    </div>


    <x-user-modal-bottom id="cancelModal" title="Batalkan Pesanan">
        <p>Anda yakin akan membatalkan pesanan ini?</p>
        <hr />

        <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Tidak</button>
            <button type="button" class="btn btn-danger">Ya, Batalkan</button>
        </div>
    </x-user-modal-bottom>

    <x-user-modal-bottom id="rateModal" title="Beri Penilaian">
        <div class="text-center p-3">
            <h5>Bagaimana pesanan Anda?</h5>
            <p class="text-muted">Mohon berikan penilaian Anda terhadap pesanan ini</p>

            <!-- Bintang Penilaian -->
            <div class="d-flex justify-content-center gap-2 mb-3" id="ratingStars">
                <span class="star" onclick="setRating(1)">&#9733;</span>
                <span class="star" onclick="setRating(2)">&#9733;</span>
                <span class="star" onclick="setRating(3)">&#9733;</span>
                <span class="star" onclick="setRating(4)">&#9733;</span>
                <span class="star" onclick="setRating(5)">&#9733;</span>
            </div>

            <!-- Textarea Penilaian -->
            <textarea class="form-control mb-3" placeholder="Tuliskan penilaian Anda" rows="3"
                style="border-radius: 10px; border-color: #e0e0e0;"></textarea>

            <!-- Tambah Foto dan Video -->
            <div class="mb-3">
                <button class="btn btn-outline-primary w-100 mb-2 d-flex align-items-center justify-content-center">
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
