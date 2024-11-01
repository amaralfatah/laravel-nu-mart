@extends('layouts.app')

@section('title', 'Detail Pesanan - Nu Mart')

@section('content')
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        {{-- @dd($data) --}}
        <!-- Order Details Table -->
        <div class="row">
            <div class="col-12 col-lg-8">
                <!-- table product -->
                <div class="card mb-5">
                    <div class="card-header d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-2">Detail Pesanan</h5>
                            <p class="mb-0">Invoice: #349324342</p>
                            <p class="mb-1">Tanggal Pemesanan:
                                {{ \Carbon\Carbon::parse($data->created_at)->format('d M Y H:i') }}</p>
                            <p class="mb-1">Metode Bayar: {{ $data->payment_method }}</p>
                            <p class="mb-1">Pengiriman: {{ $data->shipping_method }}</p>

                        </div>
                        <div>
                            @if ($toko->count() > 0)
                                <button type="button" class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalResi"><i data-feather="file-text"></i> Lihat
                                    Resi</button>
                            @endif
                        </div>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table-striped table border-top">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th class="w-50">products</th>
                                    <th class="w-25">price</th>
                                    <th class="w-25">qty</th>
                                    <th>total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($data->orderItem as $orderItemvalue)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>
                                            <div class="d-flex justify-content-start align-items-center text-nowrap">
                                                <div class="avatar-wrapper">
                                                    <div class="avatar avatar-sm me-3"><img
                                                            src="{{ asset('fotoproduk') }}/{{ $orderItemvalue->subVarian->variasi->produk->fotoProduk->value('nama') }}"
                                                            alt="product-Wooden Chair" class="rounded-2"></div>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <h6 class="text-heading mb-0">
                                                        {{ $orderItemvalue->subVarian->variasi->produk->nama }}</h6>
                                                    <small>
                                                        {{ $orderItemvalue->subVarian->variasi->nama }} -
                                                        {{ $orderItemvalue->subVarian->nama }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp
                                            {{ number_format($orderItemvalue->subVarian->harga_jual, 0, ',', '.') }}
                                        </td>
                                        <td>{{ $orderItemvalue->qty }}</td>
                                        <td>{{ number_format($orderItemvalue->subVarian->harga_jual * $orderItemvalue->qty, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end align-items-center m-5 mb-4">
                        <div class="order-calculations">
                            <div class="d-flex justify-content-start mb-2">
                                <span class="w-px-100 text-heading">Subtotal:</span>
                                <h6 class="mb-0">Rp {{ number_format($data->total_price, 0, ',', '.') }}</h6>
                            </div>
                            <div class="d-flex justify-content-start mb-2">
                                <span class="w-px-100 text-heading">Discount:</span>
                                <h6 class="mb-0">Rp {{ number_format($data->discount_price, 0, ',', '.') }}</h6>
                            </div>
                            <div class="d-flex justify-content-start fw-bold">
                                <h6 class="w-px-100 mb-0">Total:</h6>
                                <h6 class="mb-0">Rp {{ number_format($data->final_price, 0, ',', '.') }}</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping activity -->
                <div class="card mb-5">
                    <div class="card-header">
                        <h5 class="card-title m-0">Aktivitas Pengiriman</h5>
                    </div>
                    <div class="card-body pt-1">
                        <ul class="timeline pb-0 mb-0">
                            <li class="timeline-item timeline-item-transparent border-primary">
                                <span class="timeline-point timeline-point-primary"></span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Order was placed (Order ID: #32543)</h6>
                                        <small class="text-muted">Tuesday 11:29 AM</small>
                                    </div>
                                    <p class="mt-3">Your order has been placed successfully</p>
                                </div>
                            </li>
                            <li class="timeline-item timeline-item-transparent border-primary">
                                <span class="timeline-point timeline-point-primary"></span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Pick-up</h6>
                                        <small class="text-muted">Wednesday 11:29 AM</small>
                                    </div>
                                    <p class="mt-3 mb-3">Pick-up scheduled with courier</p>
                                </div>
                            </li>
                            <li class="timeline-item timeline-item-transparent border-primary">
                                <span class="timeline-point timeline-point-primary"></span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Dispatched</h6>
                                        <small class="text-muted">Thursday 11:29 AM</small>
                                    </div>
                                    <p class="mt-3 mb-3">Item has been picked up by courier</p>
                                </div>
                            </li>
                            <li class="timeline-item timeline-item-transparent border-primary">
                                <span class="timeline-point timeline-point-primary"></span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Package arrived</h6>
                                        <small class="text-muted">Saturday 15:20 AM</small>
                                    </div>
                                    <p class="mt-3 mb-3">Package arrived at an Amazon facility, NY</p>
                                </div>
                            </li>
                            <li class="timeline-item timeline-item-transparent border-left-dashed">
                                <span class="timeline-point timeline-point-primary"></span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Dispatched for delivery</h6>
                                        <small class="text-muted">Today 14:12 PM</small>
                                    </div>
                                    <p class="mt-3 mb-3">Package has left an Amazon facility, NY</p>
                                </div>
                            </li>
                            <li class="timeline-item timeline-item-transparent border-transparent pb-0">
                                <span class="timeline-point timeline-point-secondary"></span>
                                <div class="timeline-event pb-0">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Delivery</h6>
                                    </div>
                                    <p class="mt-1 mb-0">Package will be delivered by tomorrow</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <!-- customer details -->
                <div class="card mb-5">
                    <div class="card-header">
                        <h5 class="card-title m-0">Detail Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-start align-items-center mb-5">
                            <div class="avatar me-3">
                                <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="Avatar"
                                    class="rounded-circle">
                            </div>
                            <div class="d-flex flex-column">
                                <a href="app-user-view-account.html" class="text-body text-nowrap">
                                    <h6 class="mb-0">{{ $data->user->name }}</h6>
                                </a>
                                <span>Terdaftar pada : {{ $data->user->created_at }}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center mb-3">
                            <span
                                class="avatar rounded-circle bg-label-success me-3 d-flex align-items-center justify-content-center"><i
                                    data-feather="shopping-cart"></i></span>
                            <h6 class="text-nowrap mb-0">{{ $data->orderItem->first()->qty }} Orders</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">Contact info</h6>
                        </div>
                        @if ($toko->count() > 0)
                            <p class=" mb-1">{{ $toko->first()->nama }}</p>
                            <p class=" mb-1">{{ $toko->first()->alamat }}</p>
                            <p class=" mb-1 mt-3">Email: {{ $toko->first()->email }}</p>
                            <p class=" mb-0">Mobile: {{ $toko->first()->hp }}</p>
                        @else
                            <p class=" mb-1"><b>Data Toko belum tersedia, silahkan hubungi admin gudang.</b></p>
                            <script>
                                Toastify({
                                    text: "Data Toko belum tersedia, silahkan hubungi admin gudang.",
                                    duration: 10000,
                                    close: true,
                                    gravity: "top", // `top` or `bottom`
                                    position: "right", // `left`, `center` or `right`
                                    stopOnFocus: true, // Prevents dismissing of toast on hover
                                    style: {
                                        background: "linear-gradient(to right, #f3616d, #f3616d)",
                                    }
                                }).showToast();
                            </script>
                        @endif
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                @foreach ($data->user->alamat->where('is_active', true) as $alamatData)
                    <div class="card mb-5">
                        <div class="card-header">
                            <h5 class="card-title m-0">Alamat Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <p class="mb-1"><b>Provinsi:</b> {{ $alamatData->provinsi }}</p>
                                <p class="mb-1"><b>Kabupaten:</b> {{ $alamatData->kabupaten }}</p>
                                <p class="mb-1"><b>Kecamatan:</b> {{ $alamatData->kecamatan }}</p>
                                <p class="mb-1"><b>Kelurahan:</b> {{ $alamatData->kelurahan }}</p>
                                <p class="mb-1"><b>Kode Pos:</b> {{ $alamatData->kode_pos }}</p>
                            </div>

                            <p><b>Alamat Detail:</b> <br> {{ $alamatData->alamat }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
    <!-- / Content -->

    <!-- modal -->
    @if ($data->count() >= 1)
        @include('kasir.orders.partials.modal-resi')
    @endif
@endsection

@push('styles')
    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-resi.css" />
@endpush
