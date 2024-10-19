<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">
            <!-- / foto produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="imgProduk">Foto Produk</label>
                <div class="col-sm-10 col-md-8">
                    <div class="card">
                        <h5 class="card-header" id="file-count">0/9</h5>
                        <div class="card-body">
                            <div>
                                <div class="dz-message needsclick">
                                    Drop files here or click to upload
                                    <span class="note needsclick">(This is just a demo dropzone. Selected files are
                                        <span class="fw-medium">not</span> actually uploaded.)</span>
                                </div>
                                <div class="fallback">
                                    <input name="foto_produk" type="file" accept="image/*" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- / video produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="videoProduk">Video Produk</label>
                <div class="col-sm-10 col-md-8">
                    <div class="card">
                        <h5 class="card-header" id="file-count-video">0/1</h5>
                        <div class="card-body">
                            <div>
                                {{-- <div action="/upload" class="dropzone needsclick" id="dropzone-basic-video"> --}}
                                <div class="dz-message needsclick">
                                    Drop files here or click to upload
                                    <span class="note needsclick">(This is just a demo dropzone. Selected files are
                                        <span class="fw-medium">not</span> actually uploaded.)</span>
                                </div>
                                <div class="fallback">
                                    <input name="video_produk" type="file" accept="video/*" max="1000000" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- / nama produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="name">
                    Nama Produk
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="nama_produk" name="nama"
                        placeholder="Masukan nama produk" value="{{ old('name', $product->name ?? '') }}"
                        oninput="generateSlug()" required>
                </div>
            </div>

            <!-- / generate slug -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="slug" name="slug"
                        placeholder="Slug generate otomatis" readonly required>
                </div>
            </div>

            <!-- / koleksi -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="collection">
                    Koleksi
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select js-example-templating" name="koleksi_id" required>
                        <option disabled {{ old('collection') ? '' : 'selected' }}>
                            {{ old('collection') ? $product->collection : 'Pilih Koleksi' }}</option>
                        @php
                            $koleksi = \App\Models\KoleksiModel::all();
                        @endphp
                        @foreach ($koleksi as $koleksiItem)
                            <option value="{{ $koleksiItem->id }}"
                                {{ old('collection') == $koleksiItem->nama ? 'selected' : '' }}>
                                {{ $koleksiItem->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- / barcode -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="barcode">
                    Barcode
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" id="barcode" name="barcode"
                            placeholder="Masukan barcode" value="{{ old('barcode', $product->barcode ?? '') }}"
                            required>
                        <span class="input-group-text">
                            <img src="{{ asset('assets/images/icon-scan.svg') }}" alt="icon scan">
                        </span>
                    </div>
                </div>
            </div>

            <!-- / expired -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="expired">
                    Tanggal Kadaluarsa
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <input type="date" name="tgl_kadaluarsa" placeholder="MM/DD/YYYY" class="form-control"
                        value="{{ old('expired', $product->expired ?? '') }}" required>
                </div>
            </div>

            <!-- / pilih supplier -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="supplier">
                    Pemasok
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select js-example-templating" name="user_id" required>
                        @php
                            $supplier = \App\Models\User::where('role', 'supplier')->get();
                        @endphp
                        <option disabled selected> cari...</option>
                        @foreach ($supplier as $supplierItem)
                            <option value="{{ $supplierItem->id }}"
                                data-image="{{ asset('sneat') }}/assets/img/elements/{{ $supplierItem->profile_picture }}">
                                {{ $supplierItem->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- / deskripsi produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="description">
                    Deskripsi Produk
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <div id="description"></div>
                    <input type="hidden" id="quill_html" name="deskripsi" value="{{ old('deskripsi') }}" required>
                </div>
            </div>

            <!-- / variasi produk new -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="variant">Variasi</label>
                <div class="col-sm-10 col-md-8">
                    <div class="outer-repeater">
                        <div data-repeater-list="outer-group" class="outer d-none" id="tambah_varian_repeater">
                            <div data-repeater-item class="outer outer-item-repeater">
                                <div class="row mb-3">
                                    <div class="card">
                                        <div class="card-header">
                                            <!-- nama varian -->
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <label for="nama_varian">Varian</label>
                                                    <input type="text" id="nama_varian" class="form-control "
                                                        placeholder="Warna" name="nama_varian" />
                                                </div>
                                                <span data-repeater-delete type="button" value="Delete"
                                                    class="outer cursor-pointer"><i data-feather="x"></i></span>
                                            </div>
                                        </div>
                                        <div class="card-body inner-repeater">
                                            <div data-repeater-list="inner-group" class="inner  row d-flex">
                                                <div data-repeater-item
                                                    class="inner inner-item-repeater col-md-3 col-6 mb-2">
                                                    <div class="mb-3">
                                                        <!-- nama varian -->
                                                        <div class="col mb-2">
                                                            <label class="form-label" for="nama_sub_varian">
                                                                Sub-varian</label>
                                                            <span class="position-relative">
                                                                <input type="text" id="nama_sub_varian"
                                                                    class="form-control inner me-2" placeholder="Biru"
                                                                    name="nama_sub_varian" />
                                                                <span
                                                                    class="align-middle position-absolute top-50 start-100 translate-middle badge border border-light rounded-circle bg-danger p-2 cursor-pointer"
                                                                    data-repeater-delete
                                                                    id="btnDeleteSubVarian">X</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-primary-custom inner"
                                                data-repeater-create id="tambahSubVarianButton">
                                                <i data-feather="plus" class="me-2"></i>
                                                <span class="align-middle">Tambah</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <hr class="mt-0">
                            </div>
                        </div>
                        <div class="mb-0">
                            <button type="button" class="btn btn-primary-custom outer" data-repeater-create
                                id="tambahVarianButton">
                                <i data-feather="plus" class="me-2"></i>
                                <span class="align-middle">Tambah Varian</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- tabel variasi produk -->
            <div class="row mb-3 d-none" id="table_varian_from_repeater">
                <label class="col-sm-2 fw-semibold text-black" for="variant">
                    Tabel Varian
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    <div class="row">
                        <div class="mb-3 d-flex justify-content-start p-0">
                            <div class="input-group input-group-sm me-2">
                                <span class="input-group-text" id="basic-addon11">Rp</span>
                                <input type="text" class="form-control form-control-sm rupiah-input"
                                    placeholder="Harga Jual" aria-label="Harga Jual"
                                    aria-describedby="basic-addon11">

                            </div>
                            <div class="input-group input-group-sm me-2">
                                <span class="input-group-text" id="basic-addon12">Rp</span>
                                <input type="text" class="form-control form-control-sm rupiah-input"
                                    placeholder="Harga Beli" aria-label="Harga Beli"
                                    aria-describedby="basic-addon12">

                            </div>
                            <div class="input-group input-group-sm">
                                <input type="number" placeholder="Stok" class="form-control form-control-sm ">
                            </div>
                            <div>
                                <button type="button"
                                    class="btn btn-primary-custom ms-2 btn-apply-all">Terapkan</button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <table class="table table-bordered table-striped" id="variantTable">
                            <thead>
                                <tr>
                                    <th>Varian 1</th>
                                    <th class="d-none">Varian 2</th>
                                    <!-- Menambahkan class untuk header sub-varian -->
                                    <th>Harga Jual</th>
                                    <th>Harga Beli</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data varian akan ditambahkan di sini -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <!-- Harga jika varian tidak ada -->
            <div id="priceInputContainer">
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="variant">
                        Stok
                        <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-10 col-md-8 d-flex gap-2">
                        <div class="col-sm-6 col-md-12">
                            <input type="number" class="form-control" name="stok" placeholder="Stok"
                                value="{{ old('stok') }}">
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="variant">
                        Harga
                        <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-10 col-md-8 d-flex gap-2">
                        <div class="col-sm-6 col-md-6">
                            <input type="text" class="form-control rupiah-input" name="harga_jual"
                                placeholder="Harga Jual" id="rupiah" value="{{ old('harga_jual') }}">
                        </div>
                        <div class="col-sm-6 col-md-6">
                            <input type="text" class="form-control rupiah-input" name="harga_beli"
                                placeholder="Harga Beli" value="{{ old('harga_beli') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- / ukuran produk -->
            <div class="row my-3">
                <label class="col-sm-2 fw-semibold text-black" for="variant">
                    Ukuran Produk
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8 d-flex gap-1">
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="number" name="berat" class="form-control" placeholder="Berat"
                                aria-describedby="berat" value="{{ old('berat') }}" required>
                            <span id="berat" class="input-group-text cursor-pointer">gr</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="number" name="panjang" class="form-control" placeholder="Panjang"
                                aria-describedby="panjang" value="{{ old('panjang') }}" required>
                            <span id="panjang" class="input-group-text cursor-pointer">cm</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="number" name="lebar" class="form-control" placeholder="Lebar"
                                aria-describedby="lebar" value="{{ old('lebar') }}" required>
                            <span id="lebar" class="input-group-text cursor-pointer">cm</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="input-group">
                            <input type="number" name="tinggi" class="form-control" placeholder="Tinggi"
                                aria-describedby="tinggi" value="{{ old('tinggi') }}" required>
                            <span id="tinggi" class="input-group-text cursor-pointer">cm</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <!-- / button submit dan cancel -->
            <div class="row mb-3">
                <div class="col-sm-12 col-md-12 d-flex  justify-content-end">
                    <a href="{{ route('admingudang.produk') }}" type="button"
                        class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>

        </div>
    </div>
</div>
