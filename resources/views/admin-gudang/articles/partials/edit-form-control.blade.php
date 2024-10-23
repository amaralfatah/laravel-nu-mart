<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">

            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="title">Judul Artikel</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="title" name="judul_artikel"
                        value="{{ old('judul_artikel', $konten->judul_artikel ?? '') }}" required
                        oninput="generateSlug()">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="slug">Slug</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="slug" name="slug"
                        value="{{ old('slug', $konten->slug ?? '') }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="thumbnail">Thumbnail</label>
                <div class="col-sm-10 col-md-8">
                    <input name="thumbnail" type="file" class="form-control" id="thumbnailInput"
                        onchange="previewImage(event)">

                    {{-- Preview gambar yang sudah ada --}}
                    @if ($konten->thumbnail)
                        <img src="{{ asset('storage/' . $konten->thumbnail) }}" alt="Thumbnail" id="currentThumbnail"
                            class="rounded mt-2" width="200">
                    @endif

                    {{-- Preview gambar baru yang dipilih --}}
                    <img id="newThumbnail" class="rounded mt-2" style="display: none;" width="200" />
                </div>
            </div>


            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="video_artikel">Video Artikel</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="url_youtube" name="video_artikel"
                        value="{{ old('video_artikel', $konten->video_artikel ?? '') }}"
                        placeholder="Masukkan URL video YouTube">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="category">Kategori</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select" id="category" name="kategori" required>
                        <option disabled selected>Pilih Kategori</option>
                        @foreach (['tech' => 'Teknologi', 'business' => 'Bisnis', 'education' => 'Pendidikan', 'health' => 'Kesehatan', 'lifestyle' => 'Gaya Hidup', 'travel' => 'Perjalanan', 'food' => 'Kuliner', 'sports' => 'Olahraga', 'other' => 'Lainnya'] as $key => $value)
                            <option value="{{ $key }}"
                                {{ old('kategori', $konten->kategori) == $key ? 'selected' : '' }}>{{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- / deskripsi produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                <div class="col-sm-10 col-md-8">
                    <div id="description">{!! $konten->deskripsi !!}</div>
                    <input type="hidden" id="quill_html" name="deskripsi" value="{{ $konten->deskripsi }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-12 d-flex justify-content-end">
                    <a href="{{ route('admingudang.pengaturan.konten') }}" class="btn btn-outline-dark">Batal</a>
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>

        </div>
    </div>
</div>
