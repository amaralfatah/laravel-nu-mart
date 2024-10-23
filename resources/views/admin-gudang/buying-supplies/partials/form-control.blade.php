<!-- / pilih supplier -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="supplierSelect">Pemasok</label>
    <div class="col-sm-10 col-md-8">
        <select class="form-select js-example-templating" name="supplier" id="supplierSelect">
            <option disabled selected> Pilih Pemasok</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" data-image="{{ asset('sneat') }}/assets/img/avatars/1.png">
                    {{ $supplier->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<!-- / tanggal pembelian -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="purchase_date">Tanggal Pembelian</label>
    <div class="col-sm-10 col-md-8">
        <input type="text" class="form-control flatPickr" id="purchase_date" name="purchase_date"
            placeholder="pilih tanggal" data-input>
    </div>
</div>

<!-- / tanggal jatuh tempo -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="due_date">Tanggal Jatuh Tempo</label>
    <div class="col-sm-10 col-md-8">
        <input type="text" class="form-control flatPickr" name="due_date" id="due_date"
            placeholder="pilih jatuh tempo" data-input>
    </div>
</div>

<!-- / deskripsi -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="due_date">Deskripsi/Catatan</label>
    <div class="col-sm-10 col-md-8">
        <div id="description">
            <p>hai</p>
        </div>
    </div>
</div>

<hr class="my-4">

<!-- / select product supplier -->
<div class="row mb-5 d-none" id="productForm">
    <div class="col-sm-12 col-md-12">
        <!-- Form produk supplier -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Produk Pemasok</h5>
                <div class="card-body">
                    <div class="form-repeater">
                        <div data-repeater-list="group-a">
                            <div data-repeater-item>
                                <div class="row">
                                    <!-- produk -->
                                    <div class="mb-6 col-md-4 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-1">Produk</label>
                                        <select class="form-select js-example-templating productSelect" name="product"
                                            id="productSelect">
                                            <option disabled selected>Pilih Produk</option>
                                        </select>

                                    </div>

                                    <!-- varian -->
                                    <div class="mb-6 col-md-2 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-4">Varian</label>
                                        <select id="form-repeater-1-4" class="form-select varianInput" name="varian">
                                            <option value="Merah - M">Merah - M</option>
                                            <option value="Merah - L">Merah - L</option>
                                            <option value="Merah - XL">Merah - XL</option>
                                            <option value="Biru - M">Biru - M</option>
                                            <option value="Biru - L">Biru - L</option>
                                            <option value="Biru - XL">Biru - XL</option>
                                        </select>
                                    </div>

                                    <!-- kuantitas -->
                                    <div class="mb-6 col-md-1 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-3">Kuantitas</label>
                                        <input type="number" class="form-control kuantitasInput" value="1"
                                            name="kuantitas" id="kuantitasInput">
                                    </div>

                                    <!-- harga -->
                                    <div class="mb-6 col-md-2 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-3">Harga</label>
                                        <input type="text" class="form-control hargaInput" value="Rp 150.000"
                                            disabled id="hargaInput" name="harga">
                                    </div>

                                    <!-- total harga -->
                                    <div class="mb-6 col-md-2 col-12 mb-0">
                                        <label class="form-label" for="form-repeater-1-3">Total Harga</label>
                                        <input type="text" class="form-control totalHargaInput" value="Rp 150.000"
                                            disabled id="totalHargaInput" name="total_harga">
                                    </div>
                                    <div class="mb-6 col-md-1 col-12 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger" data-repeater-delete>
                                            <i class="bx bx-x me-1"></i>
                                        </button>
                                    </div>
                                </div>

                                <hr class="mt-3">
                            </div>
                        </div>
                        <div class="mb-0">
                            <button type="button" class="btn btn-primary-custom" data-repeater-create>
                                <i class="bx bx-plus me-1"></i>
                                <span class="align-middle">Tambah</span>
                            </button>
                        </div>
                        </d>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- / description total -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-end">
            <div class="d-flex flex-column align-items-end">
                <div class="mb-3 text-end">
                    <h5 class="text-black">Total: Rp. 1.000.000</h5>
                    <span id="purchase_date_display">Purwakarta: Tanggal belum dipilih</span>
                </div>
                <div class="col">
                    <label for="signature" class="form-label mb-4">Tanda Tangan:</label>
                    <div class="card w-100">
                        <div class="card-body">
                            <div action="/upload" class="dropzone needsclick" id="dropzone-basic">
                                <div class="dz-message needsclick">
                                    Drop files here or click to upload
                                    <span class="note needsclick">(This is just a demo dropzone. Selected files are
                                        <span class="fw-medium">not</span> actually uploaded.)</span>
                                </div>
                                <div class="fallback">
                                    <input name="file" type="file" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="row mb-3">
        <div class="col-sm-12 col-md-12 d-flex justify-content-end">
            <a href="{{ route('pembelian-pemasok.index') }}" type="button"
                class="btn btn-outline-secondary me-2">Batal</a>
            <button type="button" class="btn btn-primary-custom">Simpan</button>
        </div>
    </div>
