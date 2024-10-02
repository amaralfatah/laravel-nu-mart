<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">
            <!-- / foto produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="imgProduk">Foto Produk</label>
                <div class="col-sm-10 col-md-8">
                    <div class="form-group mb-4">
                        <label class="form-label text-muted opacity-75 fw-medium" for="formImage" id="fileCounter">Image
                            0/9</label>
                        <!-- Menambahkan gambar yang sudah ada -->
                        @if (isset($product->images) && count($product->images) > 0)
                            @foreach ($product->images as $image)
                                <div class="dz-preview dz-file-preview photo">
                                    <div class="dz-photo">
                                        <img class="dz-thumbnail photo" data-dz-thumbnail
                                            src="{{ asset($image->path) }}">
                                    </div>
                                    <button class="dz-delete border-0 p-0" type="button" data-dz-remove>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="times">
                                            <path fill="#FFFFFF"
                                                d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L12,13.41l4.29,4.3a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42Z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="dropzone overflow-visible p-0 dropzone-drag-area form-control photo"
                                id="previews">
                                <div class="dz-default dz-message text-muted opacity-50" data-dz-message>
                                    <span>Drag file here to upload</span>
                                </div>
                                <div class="d-none" id="dzPreviewContainer">
                                    <div class="dz-preview dz-file-preview photo">
                                        <div class="dz-photo">
                                            <img class="dz-thumbnail photo" data-dz-thumbnail>
                                        </div>
                                        <button class="dz-delete border-0 p-0" type="button" data-dz-remove>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="times">
                                                <path fill="#FFFFFF"
                                                    d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L12,13.41l4.29,4.3a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42Z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="invalid-feedback fw-bold">Please upload an image.</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- / video produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="videoProduk">Video Produk</label>
                <div class="col-sm-10 col-md-8">
                    <div class="form-group mb-4">
                        <label class="form-label text-muted opacity-75 fw-medium" for="formVideo"
                            id="videoCounter">Video 0/1</label>
                        <!-- Menambahkan video yang sudah ada -->
                        <div class="dropzone overflow-visible p-0 dropzone-drag-area form-control video"
                            id="videoPreviews">
                            <div class="dz-default dz-message text-muted opacity-50" data-dz-message>
                                <span>Drag video here to upload</span>
                            </div>
                            <div class="d-none" id="dzVideoPreviewContainer">
                                <div class="dz-preview dz-file-preview video">
                                    <video class="dz-thumbnail video" data-dz-thumbnail controls>
                                        <source data-dz-source>
                                        Your browser does not support the video tag.
                                    </video>

                                </div>
                            </div>
                        </div>
                        <div class="invalid-feedback fw-bold">Please upload a video.</div>
                    </div>

                    <!-- Menampilkan video yang sudah ada -->
                    @if (isset($product->video) && $product->video)
                        <div class="dz-preview dz-file-preview video">
                            <video class="dz-thumbnail video" controls style="width: 100%; height: auto;">
                                <source src="{{ asset($product->video->path) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <button class="dz-delete border-0 p-0" type="button" data-dz-remove>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="times">
                                    <path fill="#FFFFFF"
                                        d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L12,13.41l4.29,4.3a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42Z">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>



            <!-- / nama produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="name">Nama Produk</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="name" name="name"
                        placeholder="Masukan nama produk" value="{{ old('name', $product->name ?? '') }}">
                </div>
            </div>

            <!-- / generate slug -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="slug" name="slug"
                        placeholder="slug generate otomatis" disabled value="{{ old('slug', $product->slug ?? '') }}">
                </div>
            </div>

            <!-- / koleksi -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="collection">Koleksi</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select" name="collection">
                        <option disabled {{ old('collection') ? '' : 'selected' }}>
                            {{ old('collection') ? $product->collection : 'Pilih Koleksi' }}</option>
                        @foreach ($collections as $collection)
                            <option value="{{ $collection->name }}"
                                {{ old('collection') == $collection->name ? 'selected' : '' }}>
                                {{ $collection->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- / barcode -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="barcode">Barcode</label>
                <div class="col-sm-10 col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" id="barcode" name="barcode"
                            placeholder="Masukan barcode" value="{{ old('barcode', $product->barcode ?? '') }}">
                        <span class="input-group-text">
                            <img src="{{ asset('assets/images/icon-scan.svg') }}" alt="icon scan">
                        </span>
                    </div>
                </div>
            </div>

            <!-- / expired -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="expired">Tanggal Kadaluarsa</label>
                <div class="col-sm-10 col-md-8">
                    <input type="date" placeholder="MM/DD/YYYY" class="form-control"
                        value="{{ old('expired', $product->expired ?? '') }}" />
                </div>
            </div>

            <!-- / pemasok -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="supplier">Pemasok</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select" name="supplier">
                        <option disabled {{ old('supplier') ? '' : 'selected' }}>
                            {{ old('collection') ? $product->supplier : 'Pilih Pemasok' }}</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->name }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- / deskripsi produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                <div class="col-sm-10 col-md-8">
                    <textarea id="description" class="form-control" rows="5">{{ old('description') ? $product->description : '' }}</textarea>
                </div>
            </div>

            <!-- Variasi Produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="variant">Variasi</label>
                <div class="col-sm-10 col-md-8">
                    <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                        <input type="radio" class="btn-check" name="variant" id="tidakAktif" value="off"
                            {{ old('variant', 'off') == 'off' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="tidakAktif">Tidak Aktif</label>

                        <input type="radio" class="btn-check" name="variant" id="aktif" value="on"
                            {{ old('variant') == 'on' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="aktif">Aktif</label>
                    </div>
                </div>
            </div>


            <!-- Jika variasi produk ada (Tabel Varian) -->
            <div class="row mb-3" id="variantTableContainer" style="display: none;">
                <div class="col-sm-10 col-md-10">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between items-center">
                            <h5>Varian</h5>
                            <p id="closeVariantButton"><a href="#!"><span
                                        class="badge bg-label-danger">X</span></a></p>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-striped" id="dynamicTable">
                                    <thead>
                                        <tr>
                                            <th>Varian</th>
                                            <th>Harga Beli</th>
                                            <th>Harga Jual</th>
                                            <th>Stok</th>
                                            <th>Kode Variasi</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($product) && $product->variants->isNotEmpty())
                                            @foreach ($variants as $index => $variant)
                                                <tr>
                                                    <td>
                                                        <input type="text"
                                                            name="varian[{{ $index }}][nama]"
                                                            placeholder="Nama Varian" class="form-control"
                                                            value="{{ old('varian.' . $index . '.nama', $variant->nama) }}">
                                                    </td>
                                                    <td>
                                                        <input type="text"
                                                            name="varian[{{ $index }}][purchase_price]"
                                                            placeholder="Harga Beli" class="form-control"
                                                            value="{{ old('varian.' . $index . '.purchase_price', $variant->purchase_price) }}">
                                                    </td>
                                                    <td>
                                                        <input type="text"
                                                            name="varian[{{ $index }}][selling_price]"
                                                            placeholder="Harga Jual" class="form-control"
                                                            value="{{ old('varian.' . $index . '.selling_price', $variant->selling_price) }}">
                                                    </td>
                                                    <td>
                                                        <input type="number"
                                                            name="varian[{{ $index }}][stok]"
                                                            placeholder="Stok" class="form-control"
                                                            value="{{ old('varian.' . $index . '.stok', $variant->stok) }}">
                                                    </td>
                                                    <td>
                                                        <input type="text"
                                                            name="varian[{{ $index }}][kode_varian]"
                                                            placeholder="Kode Variasi" class="form-control"
                                                            value="{{ old('varian.' . $index . '.kode_varian', $variant->kode_varian) }}">
                                                    </td>
                                                    <td>
                                                        <button type="button" id="add"
                                                            class="btn btn-success">Add</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td><input type="text" name="varian[0][nama]"
                                                        placeholder="Nama Varian" class="form-control"></td>
                                                <td><input type="text" name="varian[0][purchase_price]"
                                                        placeholder="Harga Beli" class="form-control"></td>
                                                <td><input type="text" name="varian[0][selling_price]"
                                                        placeholder="Harga Jual" class="form-control"></td>
                                                <td><input type="number" name="varian[0][stok]" placeholder="Stok"
                                                        class="form-control"></td>
                                                <td><input type="text" name="varian[0][kode_varian]"
                                                        placeholder="Kode Variasi" class="form-control"></td>
                                                <td><button type="button" id="add"
                                                        class="btn btn-success">Add</button></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Harga jika varian tidak ada -->
            <div id="priceInputContainer">
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="variant">Stok</label>
                    <div class="col-sm-10 col-md-8 d-flex gap-2">
                        <div class="col-sm-6 col-md-6">
                            <input type="text" class="form-control" name="stock_minimum"
                                placeholder="Stock Minimum"
                                value="{{ old('stock_minimum') ? $product->stock_minimum : '' }}">
                        </div>
                        <div class="col-sm-6 col-md-6">
                            <input type="text" class="form-control" name="stok" placeholder="Stok"
                                value="{{ old('stok') ? $product->stok : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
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
            </div>

            <!-- / ukuran produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="variant">Ukuran Produk</label>
                <div class="col-sm-10 col-md-8 d-flex gap-1">
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="number" class="form-control" placeholder="Berat" aria-describedby="berat"
                                value="{{ old('berat') ? $product->berat : '' }}">
                            <span id="berat" class="input-group-text cursor-pointer">kg</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="number" class="form-control" placeholder="Panjang"
                                aria-describedby="panjang" value="{{ old('panjang') ? $product->panjang : '' }}">
                            <span id="panjang" class="input-group-text cursor-pointer">cm</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Lebar" aria-describedby="lebar"
                                value="{{ old('lebar') ? $product->lebar : '' }}">
                            <span id="lebar" class="input-group-text cursor-pointer">cm</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Tinggi"
                                aria-describedby="tinggi" value="{{ old('tinggi') ? $product->tinggi : '' }}">
                            <span id="tinggi" class="input-group-text cursor-pointer">cm</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <!-- / button submit dan cancel -->
            <div class="row mb-3">
                <div class="col-sm-12 col-md-10 d-flex  justify-content-end">
                    <a href="{{ route('products.index') }}" type="button" class="btn btn-outline-dark">Batal</a>
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>

        </div>
    </div>
</div>
