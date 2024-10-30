<!-- / pilih supplier -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="supplierSelect">Pemasok</label>
    <div class="col-sm-10 col-md-8">
        <select class="form-select js-example-templating" id="supplierSelect" name="user_id"
            {{ $pembelian->user_id ? 'disabled' : '' }}>
            <option disabled {{ !$pembelian->user_id ? 'selected' : '' }}>Pilih Pemasok</option>
            @foreach ($suppliers as $supplier)
                <option data-image="{{ asset('sneat') }}/assets/img/avatars/1.png" value="{{ $supplier->id }}"
                    {{ $pembelian->user_id == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<!-- / tanggal pembelian -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="tanggal_pembelian">Tanggal Pembelian</label>
    <div class="col-sm-10 col-md-8">
        <input class="form-control flatPickr" id="tanggal_pembelian" name="tanggal_pembelian" data-input type="text"
            value="{{ old('tanggal_pembelian') ?? $pembelian->tanggal_pembelian }}" placeholder="pilih tanggal">
    </div>
</div>

<!-- / tanggal jatuh tempo -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
    <div class="col-sm-10 col-md-8">
        <input class="form-control flatPickr" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" data-input
            type="text" value="{{ old('tanggal_jatuh_tempo') ?? $pembelian->tanggal_jatuh_tempo }}"
            placeholder="pilih jatuh tempo">
    </div>
</div>

<!-- / status -->
@if (Route::currentRouteName() == 'pembelian-pemasok.edit')
    <div class="row mb-3">
        <label class="col-sm-2 fw-semibold text-black" for="status">Status</label>
        <div class="col-sm-10 col-md-8">
            <select class= "form-select" id="status" name="status"
                {{ $pembelian->status == 'selesai' ? 'disabled' : '' }}>
                <option value="proses" {{ $pembelian->status == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $pembelian->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
    </div>
@endif

<!-- / deskripsi -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="due_date">Catatan</label>
    <div class="col-sm-10 col-md-8">
        <textarea class="form-control" name="deskripsi">{{ old('deskripsi') ?? $pembelian->deskripsi }} </textarea>
    </div>
</div>

<hr class="my-4">

<!-- / select product supplier -->
<div class="row d-none mb-5" id="productForm">
    <div class="col-sm-12 col-md-12">
        <!-- Form produk supplier -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Produk Pemasok</h5>
                <div class="card-body">
                    <div class="form-repeater">
                        <div data-repeater-list="group-a">
                            @if ($pembelian->inventoriProduk->count() > 0)
                                @foreach ($pembelian->inventoriProduk as $item)
                                    <div data-repeater-item>
                                        <div class="row">
                                            <!-- produk -->
                                            <div class="col-md-4 col-6 mb-0 mb-6">
                                                <label class="form-label" for="form-repeater-1-1">Produk</label>
                                                <select class="form-select js-example-templating productSelect"
                                                    id="productSelect" name="produk_id">
                                                    <option disabled>Pilih Produk</option>
                                                    <option value="{{ $item->produk_id }}" selected>
                                                        {{ $item->produk->nama }}</option>
                                                </select>
                                            </div>

                                            <!-- varian -->
                                            <div class="col-md-3 col-6 mb-0 mb-6">
                                                <label class="form-label" for="form-repeater-1-2">Varian</label>
                                                <select class="form-select js-example-templating variantSelect"
                                                    id="variantSelect" name="varian_id">
                                                    <option disabled>Pilih Varian</option>
                                                    <option value="{{ $item->varian_id }}" selected>
                                                        {{ $item->varian->nama }}</option>
                                                </select>
                                            </div>

                                            <!-- sub varian -->
                                            <div class="col-md-3 col-6 mb-0 mb-6">
                                                <label class="form-label" for="form-repeater-1-3">Sub-Varian</label>
                                                <select class="form-select js-example-templating subVariantSelect"
                                                    id="subVariantSelect" name="sub_varian_id">
                                                    <option disabled>Pilih Sub-Varian</option>
                                                    <option value="{{ $item->sub_varian_id }}" selected>

                                                        {{ $item->subVarian->nama }}</option>
                                                </select>
                                            </div>

                                            <!-- kuantitas -->
                                            <div class="col-md-2 col-6 mb-0 mb-6">
                                                <label class="form-label" for="form-repeater-1-3">Kuantitas</label>
                                                <input class="form-control kuantitasInput" id="kuantitasInput"
                                                    name="kuantitas" type="number" value="{{ $item->kuantitas }}">
                                            </div>

                                            <!-- harga -->
                                            <div class="col-md-2 col-6 mb-0 mb-6">
                                                <label class="form-label" for="form-repeater-1-4">Harga</label>
                                                <input class="form-control rupiah-input" id="hargaInput"
                                                    name="harga_beli hargaInput" type="text"
                                                    value="{{ $item->subVarian->harga_beli }}"
                                                    placeholder="Rp 150.000">
                                            </div>

                                            <!-- total harga -->
                                            <div class="col-md-2 col-12 mb-0 mb-6">
                                                <label class="form-label" for="form-repeater-1-5">Total Harga</label>
                                                <input class="form-control totalHargaInput rupiah-input"
                                                    id="totalHargaInput" name="total_harga" type="text"
                                                    value="{{ $item->total_harga }}" placeholder="Rp 150.000">
                                            </div>

                                        </div>
                                        <hr class="mt-3">
                                    </div>
                                @endforeach
                            @else
                                {{-- Default empty repeater item if no details exist --}}
                                <div data-repeater-item>
                                    <div class="row">
                                        <!-- produk -->
                                        <div class="col-md-4 col-6 mb-0 mb-6">
                                            <label class="form-label" for="form-repeater-1-1">Produk</label>
                                            <select class="form-select js-example-templating productSelect"
                                                id="productSelect" name="produk_id">
                                                <option disabled selected>Pilih Produk</option>
                                            </select>
                                        </div>

                                        <!-- varian -->
                                        <div class="col-md-3 col-6 mb-0 mb-6">
                                            <label class="form-label" for="form-repeater-1-2">Varian</label>
                                            <select class="form-select js-example-templating variantSelect"
                                                id="variantSelect" name="varian_id">
                                                <option disabled selected>Pilih Varian</option>
                                            </select>
                                        </div>

                                        <!-- sub varian -->
                                        <div class="col-md-3 col-6 mb-0 mb-6">
                                            <label class="form-label" for="form-repeater-1-3">Sub-Varian</label>
                                            <select class="form-select js-example-templating subVariantSelect"
                                                id="subVariantSelect" name="sub_varian_id">
                                                <option disabled selected>Pilih Sub-Varian</option>
                                            </select>
                                        </div>

                                        <!-- kuantitas -->
                                        <div class="col-md-2 col-6 mb-0 mb-6">
                                            <label class="form-label" for="form-repeater-1-3">Kuantitas</label>
                                            <input class="form-control kuantitasInput" id="kuantitasInput"
                                                name="kuantitas" type="number" value="1">
                                        </div>

                                        <!-- harga -->
                                        <div class="col-md-2 col-6 mb-0 mb-6">
                                            <label class="form-label" for="form-repeater-1-4">Harga</label>
                                            <input class="form-control hargaInput" id="hargaInput" name="harga_beli"
                                                name="harga" type="text" placeholder="Rp 150.000">
                                        </div>

                                        <!-- total harga -->
                                        <div class="col-md-2 col-12 mb-0 mb-6">
                                            <label class="form-label" for="form-repeater-1-5">Total Harga</label>
                                            <input class="form-control totalHargaInput" id="totalHargaInput"
                                                name="total_harga" type="text" value=""
                                                placeholder="Rp 150.000">
                                        </div>

                                        <div class="col-md-1 col-12 d-flex align-items-end mb-6">
                                            <button class="btn btn-danger" data-repeater-delete type="button">
                                                <i class="bx bx-x me-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <hr class="mt-3">
                                </div>
                            @endif

                        </div>

                        @if (Route::currentRouteName() == 'pembelian-pemasok.create')
                            <div class="mb-0">
                                <button class="btn btn-primary-custom" data-repeater-create type="button">
                                    <i class="bx bx-plus me-1"></i>
                                    <span class="align-middle">Tambah</span>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12 d-flex justify-content-end">
        <div class="d-flex flex-column align-items-end">
            <div class="mb-3 text-end">
                <h5 class="text-black" id="total_semuanya">Total: {{ $pembelian->total_semua_harga }} </h5>
                <input id="total_harga_input" name="total_semua_harga" type="hidden"
                    value="{{ $pembelian->total_semua_harga }}">
                <span id="purchase_date_display">Purwakarta:
                    {{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->translatedFormat('d F Y') }}</span>
            </div>
            <div class="col">
                <label class="form-label mb-4" for="signature">Tanda Tangan:</label>
                <select class="form-select" id="signature" name="tanda_tangan">
                    <option disabled {{ !$pembelian->tanda_tangan ? 'selected' : '' }}>Pilih Tanda Tangan</option>
                    @foreach ($tandaTangan as $item)
                        <option value="{{ $item->foto_tanda_tangan }}"
                            {{ $item->foto_tanda_tangan == $pembelian->tanda_tangan ? 'selected' : '' }}">
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-sm-12 col-md-12 d-flex justify-content-end">
        <a class="btn btn-outline-secondary me-2" type="button"
            href="{{ route('pembelian-pemasok.index') }}">Batal</a>
        <button class="btn btn-primary-custom" type="submit">Simpan</button>
    </div>
</div>
