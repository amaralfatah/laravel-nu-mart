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
                                    <input name="foto_produk" type="file" accept="image/*"
                                        value="{{ $data->fotoProduk->value('nama') }}">
                                    <input type="text" name="old_foto" value="{{ $data->fotoProduk->value('nama') }}"
                                        hidden>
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
                                    <input type="text" name="old_video" value="{{ $data->video_produk }}" hidden>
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
                        placeholder="Masukan nama produk" value="{{ $data->nama }}" oninput="generateSlug()" required>
                </div>
            </div>

            <!-- / generate slug -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="slug" name="slug"
                        placeholder="Slug generate otomatis" value="{{ $data->slug }}" readonly required>
                </div>
            </div>

            <!-- / koleksi -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="collection">
                    Koleksi
                    <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10 col-md-8">
                    {{-- @dd(isset($data->koleksi)) --}}
                    <select class="form-select js-example-templating" name="koleksi_id" required>
                        @if (isset($data->koleksi))
                            <option value="{{ $data->koleksi->id }}"
                                data-image="{{ asset('sneat') }}/assets/img/avatars/{{ $data->koleksi->icon }}">
                                {{ $data->koleksi->nama }}
                            </option>
                        @endif
                        @php
                            $koleksi = \App\Models\Admingudang\KoleksiModel::all();
                        @endphp
                        @foreach ($koleksi as $koleksiItem)
                            <option value="{{ $koleksiItem->id }}"
                                data-image="{{ asset('sneat') }}/assets/img/avatars/{{ $koleksiItem->icon }}">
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
                            placeholder="Masukan barcode" value="{{ $data->barcode }}" required>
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
                        value="{{ $data->tgl_kadaluarsa }}" required>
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
                        <option value="{{ $data->user_id }}" disabled>{{ $data->user->name }}</option>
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
                    <div id="description">{!! $data->deskripsi !!}</div>
                    <input type="hidden" id="quill_html" name="deskripsi" value="{{ $data->deskripsi }}" required>
                </div>
            </div>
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
                                            <th>Variasi 1</th>
                                            <th>Variasi 2</th>
                                            <th>Harga Beli</th>
                                            <th>Harga Jual</th>
                                            {{-- <th>Stok</th> --}}
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- varian -->
                                        @foreach ($data->variasi as $dataItem)
                                            @foreach ($dataItem->subVariasi as $subVariasi)
                                                <tr>
                                                    <td>
                                                        <input type="hidden" id="variasi_id"
                                                            value="{{ $dataItem->id }}">
                                                        <input type="text" id="variasi_nama"
                                                            value="{{ $dataItem->nama }}">
                                                    </td>
                                                    @if ($loop->first)
                                                    @endif
                                                    <td>
                                                        <input type="hidden" id="subVariasi_id"
                                                            value="{{ $subVariasi->id }}">
                                                        <input type="text" id="subVariasi_nama"
                                                            value="{{ $subVariasi->nama }}">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="subVariasi_harga_beli"
                                                            value="{{ $subVariasi->harga_beli ?? 0 }}">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="subVariasi_harga_jual"
                                                            value="{{ $subVariasi->harga_jual ?? 0 }}">
                                                    </td>
                                                    {{-- <td>
                                                        <input type="text" id="subVariasi_stok"
                                                            value="{{ $subVariasi->stok ?? 0 }}">
                                                    </td> --}}
                                                    <td>
                                                        <button type="button"
                                                            class="btn btn-sm btn-primary btn-edit rounded">
                                                            <i class='bx bx-edit-alt'></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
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
                <div class="col-sm-10">
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="input-group">
                                <input type="number" name="berat" class="form-control" placeholder="Berat"
                                    aria-describedby="berat" value="{{ $data->berat }}" required>
                                <span id="berat" class="input-group-text cursor-pointer">gr</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="input-group">
                                <input type="number" name="panjang" class="form-control" placeholder="Panjang"
                                    aria-describedby="panjang" value="{{ $data->panjang }}" required>
                                <span id="panjang" class="input-group-text cursor-pointer">cm</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="input-group">
                                <input type="number" name="lebar" class="form-control" placeholder="Lebar"
                                    aria-describedby="lebar" value="{{ $data->lebar }}" required>
                                <span id="lebar" class="input-group-text cursor-pointer">cm</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="input-group">
                                <input type="number" name="tinggi" class="form-control" placeholder="Tinggi"
                                    aria-describedby="tinggi" value="{{ $data->tinggi }}" required>
                                <span id="tinggi" class="input-group-text cursor-pointer">cm</span>
                            </div>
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
