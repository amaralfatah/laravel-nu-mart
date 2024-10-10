@extends('layouts.app')

@section('title', 'Milku - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-start">
            <h3 class="fw-bold fs-1 text-black">Detail Produk</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="col-xxl">

                    <!-- / foto produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="imgProduk">Foto Produk</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="row">
                                @foreach ($product->images as $image)
                                    <div class="col-6 col-md-3 mb-3">
                                        <img src="{{ asset('sneat/assets/img/' . $image['path']) }}" class="img-thumbnail"
                                            style="width: 100%; max-width: 200px; height: auto;">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- / video produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="videoProduk">Vidio Produk</label>
                        <div class="col-sm-10 col-md-8">
                            <iframe src="{{ asset('sneat') }}/assets/{{ $product->video }}" width="100%" height="315"
                                frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>

                        </div>
                    </div>

                    <!-- / nama produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="name">Nama Produk</label>
                        <div class="col-sm-10 col-md-8">
                            <p>{{ $product->name }}</p>
                        </div>
                    </div>

                    <!-- / generate slug -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                        <div class="col-sm-10 col-md-8">
                            <input type="text" class="form-control" id="slug" name="slug"
                                placeholder="slug generate otomatis" disabled
                                value="{{ old('slug', $product->slug ?? '') }}">
                        </div>
                    </div>

                    <!-- / koleksi -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="collection">Koleksi</label>
                        <div class="col-sm-10 col-md-8">
                            <p>{{ $product->collection }}</p>
                        </div>
                    </div>

                    <!-- / barcode -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="barcode">Barcode</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="input-group">
                                <p>{{ $product->barcode }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- / expired -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="expired">Tanggal Kadaluarsa</label>
                        <div class="col-sm-10 col-md-8">
                            <p>20 Oktober 2004</p>
                        </div>
                    </div>

                    <!-- / pemasok -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="supplier">Pemasok</label>
                        <div class="col-sm-10 col-md-8">
                            <p>{{ $product->supplier }}</p>
                        </div>
                    </div>

                    <!-- / deskripsi produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                        <div class="col-sm-10 col-md-8">

                            {!! $product->description !!}

                        </div>
                    </div>

                    <!-- Variasi Produk -->
                    @if (!@empty($product->variants))
                        <!-- Jika variasi produk ada (Tabel Varian) -->
                        <div class="row mb-3" id="variantTableContainer">
                            <div class="col-sm-10 col-md-10">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between items-center">
                                        <h5>Varian</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive text-nowrap">
                                            <table class="table table-striped" id="dynamicTable">
                                                <thead>
                                                    <tr>
                                                        <th>Warna</th>
                                                        <th>Ukuran</th>
                                                        <th>Harga Beli</th>
                                                        <th>Harga Jual</th>
                                                        <th>Stok</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- varian -->
                                                    <tr>
                                                        <td rowspan="3">Merah</td>
                                                        <td>M</td>
                                                        <td>Rp 500.000</td>
                                                        <td>Rp. 600.000</td>
                                                        <td>50</td>
                                                    </tr>
                                                    <tr>
                                                        <td>L</td>
                                                        <td>Rp 600.000</td>
                                                        <td>Rp. 700.000</td>
                                                        <td>50</td>
                                                    </tr>
                                                    <tr>
                                                        <td>XL</td>
                                                        <td>Rp 700.000</td>
                                                        <td>Rp. 800.000</td>
                                                        <td>50</td>
                                                    </tr>
                                                    <!-- varian -->
                                                    <tr>
                                                        <td rowspan="3">Biru</td>
                                                        <td>M</td>
                                                        <td>Rp 500.000</td>
                                                        <td>Rp. 600.000</td>
                                                        <td>50</td>
                                                    </tr>
                                                    <tr>
                                                        <td>L</td>
                                                        <td>Rp 600.000</td>
                                                        <td>Rp. 700.000</td>
                                                        <td>50</td>
                                                    </tr>
                                                    <tr>
                                                        <td>XL</td>
                                                        <td>Rp 700.000</td>
                                                        <td>Rp. 800.000</td>
                                                        <td>50</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Stok jika varian tidak ada -->
                        <div class="row mb-3" id="priceInputContainer">
                            <label class="col-sm-2 fw-semibold text-black" for="variant">Stok</label>
                            <div class="col-sm-10 col-md-8 d-flex gap-2">
                                <div class="col-sm-6 col-md-6">
                                    <p>{{ $product->stock_minimum }}</p>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <p>{{ $product->stock }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Harga jika varian tidak ada -->
                        <div class="row mb-3" id="priceInputContainer">
                            <label class="col-sm-2 fw-semibold text-black" for="variant">Harga</label>
                            <div class="col-sm-10 col-md-8 d-flex gap-2">
                                <div class="col-sm-6 col-md-6">
                                    <input type="text" class="form-control" name="selling_price" placeholder="Harga Jual"
                                        value="{{ old('selling_price') ? $product->selling_price : '' }}">
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <input type="text" class="form-control" name="purchase_price"
                                        placeholder="Harga Beli"
                                        value="{{ old('purchase_price') ? $product->purchase_price : '' }}">
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- / ukuran produk -->
                    <div class="row mb-5">
                        <label class="col-sm-2 fw-semibold text-black" for="variant">Ukuran Produk</label>
                        <div class="col-sm-10 col-md-8 d-flex gap-1">
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="weight"
                                        aria-describedby="weight" value="{{ $product->weight }}" disabled>
                                    <span id="weight" class="input-group-text cursor-pointer">kg</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="length"
                                        aria-describedby="length" value="{{ $product->length }}" disabled>
                                    <span id="length" class="input-group-text cursor-pointer">cm</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="width"
                                        aria-describedby="width" value="{{ $product->width }}" disabled>
                                    <span id="width" class="input-group-text cursor-pointer">cm</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="height"
                                        aria-describedby="height" value="{{ $product->weight }}" disabled>
                                    <span id="height" class="input-group-text cursor-pointer">cm</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <!-- / button submit dan cancel -->
                    <div class="row mb-3">
                        <div class="col-sm-12 col-md-12 d-flex  justify-content-end">
                            <a href="{{ route('products.index') }}" type="button"
                                class="btn btn-outline-dark">kembali</a>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

@endsection
