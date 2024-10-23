{{-- form tambah --}}
<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">
            <!-- Judul Artikel -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="title">Judul Artikel</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="title" name="judul_artikel"
                        placeholder="Masukan judul artikel" value="{{ old('judul_artikel') }}" required
                        oninput="generateSlug()">
                </div>
            </div>

            <!-- Slug -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="slug" name="slug" placeholder="Slug otomatis"
                        readonly value="{{ old('slug') }}">
                </div>
            </div>

            <!-- Thumbnail -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="thumbnail">Thumbnail</label>
                <div class="col-sm-10 col-md-8">
                    <input name="thumbnail" type="file" class="form-control" id="thumbnailInput" required />
                </div>
            </div>

            <!-- Video URL -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="url_youtube">Video Artikel</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="url_youtube" name="video_artikel"
                        placeholder="Masukkan URL video YouTube" value="{{ old('video_artikel') }}">
                </div>
            </div>

            <!-- Kategori -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="category">Kategori</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select" id="category" name="kategori" required>
                        <option disabled selected value="">Pilih Kategori</option>
                        <option value="tech">Teknologi</option>
                        <option value="business">Bisnis</option>
                        <option value="education">Pendidikan</option>
                        <option value="health">Kesehatan</option>
                        <option value="lifestyle">Gaya Hidup</option>
                        <option value="travel">Perjalanan</option>
                        <option value="food">Kuliner</option>
                        <option value="sports">Olahraga</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi</label>
                <div class="col-sm-10 col-md-8">
                    <textarea class="form-control" id="description" name="deskripsi" placeholder="Isi deskripsi konten">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-12 col-md-12 d-flex justify-content-end">
                    <a href="{{ route('admingudang.pengaturan.konten') }}" type="button"
                        class="btn btn-outline-dark">Batal</a>
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>
