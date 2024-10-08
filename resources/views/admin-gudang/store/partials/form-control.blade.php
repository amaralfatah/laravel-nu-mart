<!-- / foto profile -->
<div class="row mb-4">
    <label class="col-sm-2 fw-semibold text-black" for="name">Foto Profil Toko</label>
    <div class="col-sm-10 col-md-8">
        <div class="d-flex align-items-start align-items-sm-center gap-3 pb-4 border-bottom">
            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="user-avatar"
                class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
            <div class="button-wrapper">
                <label for="upload" class="btn btn-primary-custom me-3 mb-4" tabindex="0">
                    <span class="d-none d-sm-block">Upload new photo</span>
                    <i class="bx bx-upload d-block d-sm-none"></i>
                    <input type="file" id="upload" class="account-file-input" hidden
                        accept="image/png, image/jpeg" />
                </label>
                <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                    <i class="bx bx-reset d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Reset</span>
                </button>

                <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
            </div>
        </div>
    </div>
</div>

<!-- / nama pengguna -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="name">Nama Toko</label>
    <div class="col-sm-10 col-md-8">
        <input type="text" class="form-control" id="name" name="name" value="Fahmy Fauzi">
    </div>
</div>


<!-- / email pengguna -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="email">Alamat Email Toko</label>
    <div class="col-sm-10 col-md-8">
        <div class="input-group input-group-merge">
            <span class="input-group-text" id="email"><i data-feather="mail"></i></span>
            <input type="text" class="form-control" aria-label="nu-mart@example.com" aria-describedby="email"
                value="fahmyfauzii@gmail.com">
        </div>
    </div>
</div>

<!-- / no hp atau whatsapp pengguna -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="phone">No HP / Whatsapp</label>
    <div class="col-sm-10 col-md-8">
        <div class="input-group input-group-merge">
            <span class="input-group-text" id="phone"><i data-feather="phone"></i></span>
            <input type="text" class="form-control" value="081234567890" aria-label="081234567890"
                aria-describedby="phone">
        </div>
    </div>
</div>

<!-- / alamat pengguna -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="phone">Alamat</label>
    <div class="col-sm-10 col-md-8">
        <div class="row g-6 mb-3">
            <!-- / provinsi -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="province">Provinsi</label>
                <select class="form-select js-example-templating" name="province">
                    <option selected disabled>Pilih Provinsi</option>
                    <option value="Jawa Barat">Jawa Barat</option>
                    <option value="Jawa Timur">Jawa Timur</option>
                    <option value="Jawa Tengah">Jawa Tengah</option>
                </select>

            </div>

            <!-- / kabupaten -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="regency">Kabupaten</label>
                <select class="form-select js-example-templating" name="regency">
                    <option selected disabled>Pilih Kabupaten</option>
                    <option value="Kab. Ciamis">Kab. Ciamis</option>
                    <option value="Kota Tasikmalaya">Kota Tasikmalaya</option>
                    <option value="Purwakarta">Purwakarta</option>
                </select>
            </div>

            <!-- / kecamatan -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="district">Kecamatan</label>
                <select class="form-select js-example-templating" name="district">
                    <option selected disabled>Pilih Kabupaten</option>
                    <option value="Kab. Ciamis">Kab. Ciamis</option>
                    <option value="Kota Tasikmalaya">Kota Tasikmalaya</option>
                    <option value="Purwakarta">Purwakarta</option>
                </select>
            </div>

            <!-- / kelurahan -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="village">Kelurahan</label>
                <select class="form-select js-example-templating" name="village">
                    <option selected disabled>Pilih Kabupaten</option>
                    <option value="Pesawahan">Pesawahan</option>
                    <option value="Cineam">Cineam</option>
                    <option value="Cibereum">Cibereum</option>
                </select>
            </div>

            <!-- / kode pos -->
            <div class="col mb-3">
                <label class="form-label" for="postal_code">Kode Pos</label>
                <select class="form-select js-example-templating" name="village">
                    <option selected disabled>Pilih Kode Pos</option>
                    <option value="123456">123456</option>
                    <option value="456781">456781</option>
                    <option value="432563">432563</option>
                </select>
            </div>
        </div>
        <label class="form-label" for="regency">Alamat Detail</label>
        <textarea name="alamat_detail" rows="4" class="form-control">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Molestias, quia!</textarea>

    </div>
</div>

<hr class="my-4">

<!-- Form Repeater Bank -->
<div class="row mb-3">
    <label class="col-sm-12 col-md-2 fw-semibold text-black" for="name">Rekening Bank</label>
    <div class="col-sm-12 col-md-10">
        <div class="form-repeater">
            <div data-repeater-list="group-a">
                <div data-repeater-item>
                    <div class="row mb-3">
                        <!-- Nama Bank -->
                        <div class="col-12 col-sm-6 col-md-3 mb-2">
                            <label class="form-label" for="nama_bank">Nama Bank</label>
                            <select id="nama_bank" class="form-select">
                                <option selected disabled>Pilih Bank</option>
                                <option value="BCA">BCA</option>
                                <option value="BNI">BNI</option>
                                <option value="BRI">BRI</option>
                                <option value="Dana">Dana</option>
                                <option value="Ovo">Ovo</option>
                            </select>
                        </div>

                        <!-- Nomor Rekening -->
                        <div class="col-12 col-sm-6 col-md-3 mb-2">
                            <label class="form-label" for="nomor_rekening">Nomor Rekening</label>
                            <input type="text" id="nomor_rekening" class="form-control"
                                placeholder="12321232323" />
                        </div>

                        <!-- Nama Pemilik -->
                        <div class="col-12 col-sm-6 col-md-3 mb-2">
                            <label class="form-label" for="nama_pemilik">Nama Pemilik</label>
                            <input type="text" id="nama_pemilik" class="form-control"
                                placeholder="Nama Pemilik" />
                        </div>

                        <!-- Tombol Delete -->
                        <div class="col-12 col-sm-6 col-md-2 d-flex align-items-end mb-2">
                            <button class="btn btn-danger " data-repeater-delete>
                                <span class="align-middle">X</span>
                            </button>
                        </div>
                    </div>
                    <hr class="mt-0">
                </div>
            </div>
            <div class="mb-0">
                <button class="btn btn-primary-custom" data-repeater-create>
                    <i data-feather="plus" class="me-2"></i>
                    <span class="align-middle">Add</span>
                </button>
            </div>
        </div>
    </div>
</div>
<!-- /Form Repeater -->

<hr class="my-4">
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="phone">Fitur Toko Libur</label>
    <div class="col-sm-10 col-md-8">
        <div class="form-check form-switch">
            <input class="form-check-input check" type="checkbox" role="switch" id="flexSwitchCheckDefault">
        </div>
        <p>Aktifkan Fitur Toko Libur agar Pembeli tidak dapat membuat pesanan. Pesanan yang ada tetap harus
            diselesaikan. Kamu akan tetap menerima permintaan pengembalian/pembatalan, mohon tetap membalas permintaan
            tersebut. Perubahan akan memerlukan waktu 1 jam.</p>
    </div>
</div>
<hr class="my-4">
<!-- / save or cancel -->
<div class="row mb-3">
    <label for="" class="col-sm-2"></label>
    <div class="col-sm-10 col-md-8 d-flex justify-content-end">

        <button type="button" class="btn btn-primary-custom "><span><i></i></span>
            Simpan</button>
    </div>
</div>
