<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">
            <!-- / nama produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="nama_promosi">Nama Promosi</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="nama_promosi" name="nama_promosi"
                        placeholder="Masukan nama produk" value="{{ old('nama_promosi') }}">
                </div>
            </div>

            <!-- / generate slug -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="slug" name="slug"
                        placeholder="slug generate otomatis" disabled value="{{ old('slug') }}">
                </div>
            </div>

            <!-- / foto produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="gambar_banner">Gambar Banner</label>
                <div class="col-sm-10 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <div action="/upload" class="dropzone needsclick" id="dropzone-basic">
                                <div class="dz-message needsclick">
                                    Drop files here or click to upload
                                    <span class="note needsclick">(This is just a demo dropzone. Selected files are
                                        <span class="fw-medium">not</span> actually uploaded.)</span>
                                </div>
                                <div class="fallback">
                                    <input name="gambar_banner" type="file" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- / periode diskon -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="masa_berlaku">Masa Berlaku</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="masa_berlaku" name="masa_berlaku"
                        placeholder="Masukan periode voucher">
                </div>
            </div>

            <!-- / pilih produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="produk">Pilih Produk</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select js-example-basic-hide-search-multi" name="produk" multiple>
                        <option value="Naruto" data-image="{{ asset('sneat') }}/assets/img/elements/2.jpg">
                            Naruto</option>
                        <option value="Upin" data-image="{{ asset('sneat') }}/assets/img/elements/3.jpg"> Upin
                        </option>
                        <option value="Ipin" data-image="{{ asset('sneat') }}/assets/img/elements/4.jpg"> Ipin
                        </option>
                    </select>
                </div>
            </div>

            <!-- / deskripsi produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                <div class="col-sm-10 col-md-8">
                    <div id="description">
                        <p>Hai</p>
                    </div>
                    {{-- <textarea id="" class="" rows="5">{{ old('description') }}</textarea> --}}
                </div>
            </div>

            <hr>
            <!-- / button submit dan cancel -->
            <div class="row mb-3">
                <div class="col-sm-12 col-md-12 d-flex  justify-content-end">
                    <a href="{{ route('banners.index') }}" type="button" class="btn btn-outline-dark">Batal</a>
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>

        </div>
    </div>
</div>
