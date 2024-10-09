@extends('layouts.app')

@section('title', 'Detail Pesanan - Nu Mart')

@section('content')
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Order Details Table -->
        <div class="row">
            <div class="col-12 col-lg-8">
                <!-- table product -->
                <div class="card mb-5">
                    <div class="card-header d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-2">Detail Pesanan</h5>
                            <p class="mb-0">Invoice: #349324342</p>
                            <p class="mb-1">Tanggal Pemesanan: 10 Agustus 2024</p>
                            <p class="mb-1">Metode Bayar: QRIS</p>
                            <p class="mb-1">Pengiriman: JNT Cargo</p>

                        </div>
                        <div>
                            <button type="button" class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalResi"><i data-feather="file-text"></i> Lihat
                                Resi</button>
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
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">Wooden Chair</h6><small>Warna:
                                                    Putih</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp 10.000</td>
                                    <td>5</td>
                                    <td>Rp 50.000</td>
                                </tr>
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">Wooden Chair</h6><small>Warna:
                                                    Putih</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp 10.000</td>
                                    <td>5</td>
                                    <td>Rp 50.000</td>
                                </tr>
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">Wooden Chair</h6><small>Warna:
                                                    Putih</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp 10.000</td>
                                    <td>5</td>
                                    <td>Rp 50.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end align-items-center m-5 mb-4">
                        <div class="order-calculations">
                            <div class="d-flex justify-content-start mb-2">
                                <span class="w-px-100 text-heading">Subtotal:</span>
                                <h6 class="mb-0">Rp 50.000</h6>
                            </div>
                            <div class="d-flex justify-content-start mb-2">
                                <span class="w-px-100 text-heading">Discount:</span>
                                <h6 class="mb-0">Rp 1000</h6>
                            </div>
                            <div class="d-flex justify-content-start fw-bold">
                                <h6 class="w-px-100 mb-0">Total:</h6>
                                <h6 class="mb-0">Rp 49.000</h6>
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
                                    <h6 class="mb-0">Shamus Tuttle</h6>
                                </a>
                                <span>Customer ID: #58909</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center mb-3">
                            <span
                                class="avatar rounded-circle bg-label-success me-3 d-flex align-items-center justify-content-center"><i
                                    data-feather="shopping-cart"></i></span>
                            <h6 class="text-nowrap mb-0">12 Orders</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">Contact info</h6>
                        </div>
                        <p class=" mb-1">Email: ahmadfauzi19@example.com</p>
                        <p class=" mb-0">Mobile: +62 82123 456 789</p>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="card mb-5">
                    <div class="card-header">
                        <h5 class="card-title m-0">Alamat Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <p class="mb-1">Provinsi: Jawa Barat</p>
                            <p class="mb-1">Kabupaten: Purwakarta</p>
                            <p class="mb-1">Kecamatan: Pesawahan</p>
                            <p class="mb-1">Kelurahan: Pesawahan Kidul</p>
                            <p class="mb-1">Kode Pos: 123456</p>
                        </div>

                        <p>Detail: Lorem ipsum dolor sit amet consectetur adipisicing elit. Maiores, adipisci.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- / Content -->

    <!-- modal -->
    @include('kasir.orders.partials.modal-resi')
@endsection

@push('styles')
    <style>
        .container {
            border: 1px dashed #000;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header img {
            height: 30px;
        }

        .barcode {
            text-align: center;
            margin: 20px 0;
        }

        .barcode img {
            width: 100%;
            max-width: 300px;
        }

        .info {
            display: flex;
            justify-content: space-between;
        }

        .info div {
            width: 48%;
        }

        .product-info {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }

        .product-info table {
            width: 100%;
        }

        .product-info table th,
        .product-info table td {
            text-align: left;
            padding: 5px 0;
        }

        .note {
            border: 1px solid #000;
            padding: 10px;
            margin: 10px 0;
            font-size: 14px;
        }
    </style>
@endpush
