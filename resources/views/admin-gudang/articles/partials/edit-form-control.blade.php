{{-- form edit --}}
<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">
            <!-- / nama produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="title">Judul Artikel</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="title" name="title"
                        placeholder="Masukan nama produk" value="{{ old('title') }}">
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
                <label class="col-sm-2 fw-semibold text-black" for="thumbnail">Thumbnail</label>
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
                                    <input name="file" type="file" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- / url video youtube -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="url_youtube">Video Artikel</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="url_youtube" name="url_youtube"
                        placeholder="Masukan url vidio youtube " value="{{ old('url_youtube') }}">
                </div>
            </div>

            <!-- / pilih kategori -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="category">Kategori</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select js-example-basic-single" id="category" name="category">
                        <option disabled selected> Pilih Kategori</option>
                        <option value="tech">Teknologi</option>
                        <option value="business">Bisnis</option>
                        <option value="education">Pendidikan</option>
                        <option value="health">Kesehatan</option>
                        <option value="lifestyle">Gaya Hidup</option>
                        <option value="travel">Perjalanan</option>
                        <option value="food">Kuliner</option>
                        <option value="sports">Olahraga</option>
                        <option value="other">Lainnya"></option>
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
                </div>
            </div>


            <hr>
            <!-- / button submit dan cancel -->
            <div class="row mb-3">
                <div class="col-sm-12 col-md-12 d-flex  justify-content-end">
                    <a href="{{ route('admingudang.pengaturan.konten') }}" type="button"
                        class="btn btn-outline-dark">Batal</a>
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>
