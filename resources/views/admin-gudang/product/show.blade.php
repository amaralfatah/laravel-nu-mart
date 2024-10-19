@extends('layouts.app')
@section('title', 'Detail Produk - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-start">
            <h3 class="fw-bold fs-1 text-black">Detail Produk</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="col-xxl">

                    @foreach ($data->fotoProduk as $gambarItem)
                        <!-- / foto produk -->
                        <div class="row mb-3">
                            <label class="col-sm-2 fw-semibold text-black" for="imgProduk">Foto Produk</label>
                            <div class="col-sm-10 col-md-8">
                                <div class="row">
                                    <div class="col-6 col-md-3 mb-3">
                                        <img src="{{ asset('fotoproduk') . '/' . $gambarItem->nama }}" class="img-thumbnail"
                                            style="width: 100%; max-width: 200px; height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- / video produk -->
                    {{-- @dd(asset('videoproduk') . '/' . $data->video_produk) --}}
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="videoProduk">Vidio Produk</label>
                        <div class="col-sm-10 col-md-8">
                            @isset($data->video_produk)
                                <iframe src="{{ asset('videoproduk') . '/' . $data->video_produk }}" width="100%"
                                    height="315" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                            @else
                                <h5>Video Tidak Ada</h5>
                            @endisset


                        </div>
                    </div>

                    <!-- / nama produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="name">Nama Produk</label>
                        <div class="col-sm-10 col-md-8">
                            <p>{{ $data->nama }}</p>
                        </div>
                    </div>

                    <!-- / generate slug -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                        <div class="col-sm-10 col-md-8">
                            <input type="text" class="form-control" id="slug" name="slug"
                                placeholder="slug generate otomatis" disabled value="{{ $data->slug }}">
                        </div>
                    </div>

                    <!-- / koleksi -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="collection">Koleksi</label>
                        <div class="col-sm-10 col-md-8">
                            <p>{{ isset($data->koleksi) ? $data->koleksi->name : '-' }}</p>
                        </div>
                    </div>

                    <!-- / barcode -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="barcode">Barcode</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="input-group">
                                <p>{{ $data->barcode }}</p>
                                <img src='https://public-api.qr-code-generator.com/v1/create/free?image_format=SVG&image_width=500&foreground_color=%23000000&frame_color=%23000000&frame_name=no-frame&qr_code_logo=&qr_code_pattern=
                                &qr_code_text={{ $data->barcode }}'
                                    rel="nofollow" alt="qr code" width="400" height="400">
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
                            <p>{{ $data->user->name }}</p>
                        </div>
                    </div>

                    <!-- / deskripsi produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                        <div class="col-sm-10 col-md-8">
                            {!! $data->deskripsi !!}
                        </div>
                    </div>
                    <!-- Variasi Produk -->
                    @if ($data->variasi->count() > 1)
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
                                                    @foreach ($data->variasi as $variasiItem)
                                                        <tr>
                                                            <td>{{ $variasiItem->varian }}</td>
                                                            <td>{{ $variasiItem->sub_varian }}</td>
                                                            <td>{{ $variasiItem->harga_beli }}</td>
                                                            <td>{{ $variasiItem->harga_jual }}</td>
                                                            <td>{{ $variasiItem->stok }}</td>
                                                        </tr>
                                                    @endforeach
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
                                <div class="col-sm-12 col-md-12">
                                    <p>{{ $data->variasi->value('stok') }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Harga jika varian tidak ada -->
                        <div class="row mb-3" id="priceInputContainer">
                            <label class="col-sm-2 fw-semibold text-black" for="variant">Harga jual | beli</label>
                            <div class="col-sm-10 col-md-8 d-flex gap-2">
                                <div class="col-sm-6 col-md-6">
                                    <input type="text" class="form-control" name="selling_price" placeholder="Harga Jual"
                                        value="{{ $data->variasi->value('harga_jual') }}" readonly>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <input type="text" class="form-control" name="purchase_price"
                                        placeholder="Harga Beli" value="{{ $data->variasi->value('harga_beli') }}"
                                        readonly>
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
                                        aria-describedby="weight" value="{{ $data->berat }}" disabled>
                                    <span id="weight" class="input-group-text cursor-pointer">kg</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="length"
                                        aria-describedby="length" value="{{ $data->panjang }}" disabled>
                                    <span id="length" class="input-group-text cursor-pointer">cm</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="width"
                                        aria-describedby="width" value="{{ $data->lebar }}" disabled>
                                    <span id="width" class="input-group-text cursor-pointer">cm</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="height"
                                        aria-describedby="height" value="{{ $data->tinggi }}" disabled>
                                    <span id="height" class="input-group-text cursor-pointer">cm</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <!-- / button submit dan cancel -->
                    <div class="row mb-3">
                        <div class="col-sm-12 col-md-12 d-flex  justify-content-end">
                            <a href="{{ route('admingudang.produk') }}" type="button"
                                class="btn btn-outline-dark">kembali</a>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

@endsection
