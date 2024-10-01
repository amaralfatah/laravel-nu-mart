@extends('layouts.app')
@section('title', 'Edit Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Detail Pembelian</h3>
        </div>

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                <!-- / nama produk -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="invoice">Invoice</label>
                    <div class="col-sm-10 col-md-8">
                        <p>#123312232323</p>
                    </div>
                </div>

                <!-- / pilih supplier -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="supplier">Pemasok</label>
                    <div class="col-sm-10 col-md-8">
                        <p>Reza Arab</p>
                    </div>
                </div>

                <!-- / tanggal pembelian -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="purchase_date">Tanggal Pembelian</label>
                    <div class="col-sm-10 col-md-8">
                        <p>{{ date('d F Y') }}</p>
                    </div>
                </div>

                <!-- / tanggal jatuh tempo -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="due_date">Tanggal Jatuh Tempo</label>
                    <div class="col-sm-10 col-md-8">
                        <p>20 Desember 2024</p>
                    </div>
                </div>

                <!-- / deskripsi -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="due_date">Deskripsi/Catatan</label>
                    <div class="col-sm-10 col-md-8">
                        <p>
                            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Aspernatur est alias aliquid dolor
                            iure libero ex voluptatem? Nulla repellat aut quis eos neque minima eius distinctio voluptatibus
                            commodi, quisquam odio ea quia hic vitae perspiciatis deserunt necessitatibus veritatis, aperiam
                            veniam perferendis a aliquam unde quae voluptas. Odit eligendi atque temporibus ab corporis
                            culpa, quod officia accusantium voluptatem. Quasi distinctio perspiciatis nemo iste quibusdam
                            officiis ullam dolorem, qui consectetur, vel laudantium odio quidem expedita. Assumenda deserunt
                            fugiat blanditiis, facere facilis, deleniti ipsam voluptas distinctio ut, maxime fugit sit.
                            Praesentium porro dolor, voluptas impedit voluptates totam repellat fugiat exercitationem
                            deserunt voluptatibus ducimus?
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <!-- / table product supplier -->
                <div class="row-mb-3">
                    <div class="col-sm-12 col-md-12">
                        <div class="table-responsive text-nowrap">
                            <table class="table-striped table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Koleksi</th>
                                        <th>Varian</th>
                                        <th>Kuantitas</th>
                                        <th>Harga</th>
                                        <th>Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    <tr>
                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Macbook Pro M1</span>
                                        </td>
                                        <td>Elektronik</td>
                                        <td>Varian</td>
                                        <td>20</td>
                                        <td>Rp 200.000</td>
                                        <td>Rp. 5000.000</td>
                                    </tr>
                                    <tr>

                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Macbook Pro M1</span>
                                        </td>
                                        <td>Elektronik</td>
                                        <td>Varian</td>
                                        <td>20</td>
                                        <td>Rp 200.000</td>
                                        <td>Rp. 5000.000</td>
                                    </tr>
                                    <tr>

                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Macbook Pro M1</span>
                                        </td>
                                        <td>Elektronik</td>
                                        <td>Varian</td>
                                        <td>20</td>
                                        <td>Rp 200.000</td>
                                        <td>Rp. 5000.000</td>
                                    </tr>
                                    <tr>

                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Macbook Pro M1</span>
                                        </td>
                                        <td>Elektronik</td>
                                        <td>Varian</td>
                                        <td>20</td>
                                        <td>Rp 200.000</td>
                                        <td>Rp. 5000.000</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <!-- / description total -->
                <div class="row mt-5 mb-3">
                    <div class="col-sm-12 col-md-12 d-flex justify-content-end">
                        <div class="d-flex flex-column align-items-end">
                            <div>
                                <h5 class="text-black fw-bold fs-4">Total : Rp. 1.000.000</h5>
                            </div>
                            <div class="mb-3">
                                <label for="date">Purwakarta,</label>
                                <span>{{ date('d F Y') }}</span>
                            </div>
                            <div>
                                <label for="signature">Tanda Tangan:</label>
                                <div class="signature-box">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- / print -->
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-12 d-flex justify-content-end">
                        <a href="{{ route('buying-supplies.index') }}" type="button"
                            class="btn btn-secondary me-2">Kembali</a>
                        <button type="button" class="btn btn-primary"><span><i data-feather="printer"></i></span>
                            Print</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
