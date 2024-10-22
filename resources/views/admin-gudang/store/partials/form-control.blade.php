{{-- admingudang/store/edit/partials/form-control --}}

<!-- Form -->
@if ($toko)
    <!-- Jika toko ada, gunakan PUT untuk update -->
    <form action="{{ route('admingudang.pengaturan.toko.put', $toko->id) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
    @else
        <!-- Jika toko tidak ada, gunakan POST untuk create -->
        <form action="{{ route('admingudang.pengaturan.toko.post') }}" method="POST" enctype="multipart/form-data">
@endif
@csrf


<!-- / foto profile -->
<!-- / Foto Profil Toko -->
<div class="row mb-4">
    <label class="col-sm-2 fw-semibold text-black" for="upload">Foto Profil Toko</label>
    <div class="col-sm-10 col-md-8">
        <div class="d-flex align-items-start align-items-sm-center gap-3 pb-4 border-bottom">
            <img src="{{ $toko && $toko->avatar ? asset($toko->avatar) : asset('sneat/assets/img/avatars/1.png') }}"
                alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
            <div class="button-wrapper">
                <label for="upload" class="btn btn-primary-custom me-3 mb-4" tabindex="0">
                    <span class="d-none d-sm-block">Upload new photo</span>
                    <i class="bx bx-upload d-block d-sm-none"></i>
                    <input type="file" id="upload" class="account-file-input" hidden
                        accept="image/png, image/jpeg" name="avatar" />
                </label>
                <button type="button" class="btn btn-outline-secondary account-image-reset mb-4" id="reset-avatar">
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
    <label class="col-sm-2 fw-semibold text-black" for="nama">Nama Toko</label>
    <div class="col-sm-10 col-md-8">
        <input type="text" class="form-control" id="nama" name="nama"
            value="{{ $toko ? $toko->nama : old('nama') }}">
    </div>
</div>

<!-- / email pengguna -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="email">Alamat Email Toko</label>
    <div class="col-sm-10 col-md-8">
        <div class="input-group input-group-merge">
            <span class="input-group-text" id="email"><i data-feather="mail"></i></span>
            <input type="text" class="form-control" aria-label="email" aria-describedby="email" name="email"
                value="{{ $toko ? $toko->email : old('email') }}">
        </div>
    </div>
</div>

<!-- / no hp atau whatsapp pengguna -->
<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="phone">No HP / Whatsapp</label>
    <div class="col-sm-10 col-md-8">
        <div class="input-group input-group-merge">
            <span class="input-group-text" id="phone"><i data-feather="phone"></i></span>
            <input type="text" class="form-control" name="hp" value="{{ $toko ? $toko->hp : old('hp') }}"
                aria-label="phone" aria-describedby="phone">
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
                <select class="form-select js-example-templating" id="province">
                    <option selected disabled>Pilih Provinsi</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province['id'] }}"
                            {{ $toko && $toko->provinsi == $province['name'] ? 'selected' : '' }}>
                            {{ $province['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <!-- / kabupaten -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="regency">Kabupaten</label>
                <select class="form-select js-example-templating" id="regency" disabled>
                    <option selected disabled>Pilih Kabupaten</option>
                    @if ($toko)
                        <option value="{{ $toko->kabupaten }}" selected>{{ $toko->kabupaten }}</option>
                    @endif
                </select>
            </div>

            <!-- / kecamatan -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="district">Kecamatan</label>
                <select class="form-select js-example-templating" id="district" disabled>
                    <option selected disabled>Pilih Kecamatan</option>
                    @if ($toko)
                        <option value="{{ $toko->kecamatan }}" selected>{{ $toko->kecamatan }}</option>
                    @endif
                </select>
            </div>

            <!-- / kelurahan -->
            <div class="col-md-6 mb-3">
                <label class="form-label" for="village">Kelurahan</label>
                <select class="form-select js-example-templating" id="village" disabled>
                    <option selected disabled>Pilih Kelurahan</option>
                    @if ($toko)
                        <option value="{{ $toko->kelurahan }}" selected>{{ $toko->kelurahan }}</option>
                    @endif
                </select>
            </div>

            <input type="hidden" name="provinsi" id="selected_province"
                value="{{ $toko && $toko->provinsi ? $toko->provinsi : '' }}">
            <input type="hidden" name="kabupaten" id="selected_regency"
                value="{{ $toko && $toko->kabupaten ? $toko->kabupaten : '' }}">
            <input type="hidden" name="kecamatan" id="selected_district"
                value="{{ $toko && $toko->kecamatan ? $toko->kecamatan : '' }}">
            <input type="hidden" name="kelurahan" id="selected_village"
                value="{{ $toko && $toko->kelurahan ? $toko->kelurahan : '' }}">



            <!-- / kode pos -->
            <div class="col mb-3">
                <label class="form-label" for="postal_code">Kode Pos</label>
                <input type="text" class="form-control" id="postal_code" name="kode_pos" readonly
                    value="{{ $toko ? $toko->kode_pos : old('kode_pos') }}">
            </div>
        </div>

        <!-- / alamat detail -->
        <label class="form-label" for="alamat_detail">Alamat Detail</label>
        <textarea name="alamat" id="alamat_detail" rows="4" class="form-control">{{ $toko ? $toko->alamat : old('alamat') }}</textarea>
    </div>
</div>


<!-- Form Repeater Bank -->
<!-- Form Repeater Bank -->
<div class="row mb-3">
    <label class="col-sm-12 col-md-2 fw-semibold text-black" for="name">Rekening Bank</label>
    <div class="col-sm-12 col-md-10">
        <div class="form-repeater">
            <div data-repeater-list="rekening">
                <!-- Periksa apakah ada data rekening -->
                @if ($toko && $toko->rekening)
                    <!-- Jika ada data rekening, tampilkan data -->
                    @foreach ($toko->rekening as $rekening)
                        <div data-repeater-item>
                            <div class="row mb-3">
                                <!-- Nama Bank -->
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="form-label" for="nama_bank">Nama Bank</label>
                                    <select id="nama_bank" class="form-select"
                                        name="rekening[{{ $loop->index }}][nama_bank]">
                                        <option selected disabled>Pilih Bank</option>
                                        <option value="BCA" {{ $rekening->bank == 'BCA' ? 'selected' : '' }}>BCA
                                        </option>
                                        <option value="BNI" {{ $rekening->bank == 'BNI' ? 'selected' : '' }}>BNI
                                        </option>
                                        <option value="BRI" {{ $rekening->bank == 'BRI' ? 'selected' : '' }}>BRI
                                        </option>
                                        <option value="Dana" {{ $rekening->bank == 'Dana' ? 'selected' : '' }}>Dana
                                        </option>
                                        <option value="Ovo" {{ $rekening->bank == 'Ovo' ? 'selected' : '' }}>Ovo
                                        </option>
                                    </select>
                                </div>

                                <!-- Nomor Rekening -->
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="form-label" for="nomor_rekening">Nomor Rekening</label>
                                    <input type="text" id="nomor_rekening" class="form-control"
                                        name="rekening[{{ $loop->index }}][nomor_rekening]"
                                        value="{{ $rekening->nomor_rekening }}" placeholder="12321232323" />
                                </div>

                                <!-- Nama Pemilik -->
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="form-label" for="nama_pemilik">Nama Pemilik</label>
                                    <input type="text" id="nama_pemilik" class="form-control"
                                        name="rekening[{{ $loop->index }}][nama_pemilik]"
                                        value="{{ $rekening->atas_nama }}" placeholder="Nama Pemilik" />
                                </div>

                                <!-- Tombol Delete -->
                                <div class="col-12 col-sm-6 col-md-2 d-flex align-items-end mb-2">
                                    <button class="btn btn-danger" data-repeater-delete>
                                        <span class="align-middle">X</span>
                                    </button>
                                </div>
                            </div>
                            <hr class="mt-0">
                        </div>
                    @endforeach
                @else
                    <!-- Jika tidak ada data rekening, tampilkan form kosong -->
                    <div data-repeater-item>
                        <div class="row mb-3">
                            <!-- Nama Bank -->
                            <div class="col-12 col-sm-6 col-md-3 mb-2">
                                <label class="form-label" for="nama_bank">Nama Bank</label>
                                <select id="nama_bank" class="form-select" name="rekening[0][nama_bank]">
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
                                    name="rekening[0][nomor_rekening]" placeholder="12321232323" />
                            </div>

                            <!-- Nama Pemilik -->
                            <div class="col-12 col-sm-6 col-md-3 mb-2">
                                <label class="form-label" for="nama_pemilik">Nama Pemilik</label>
                                <input type="text" id="nama_pemilik" class="form-control"
                                    name="rekening[0][nama_pemilik]" placeholder="Nama Pemilik" />
                            </div>

                            <!-- Tombol Delete -->
                            <div class="col-12 col-sm-6 col-md-2 d-flex align-items-end mb-2">
                                <button class="btn btn-danger" data-repeater-delete>
                                    <span class="align-middle">X</span>
                                </button>
                            </div>
                        </div>
                        <hr class="mt-0">
                    </div>
                @endif
            </div>
            <!-- Tombol Add -->
            <div class="mb-0">
                <a href="#" class="btn btn-primary-custom" data-repeater-create>
                    <i data-feather="plus" class="me-2"></i>
                    <span class="align-middle">Add</span>
                </a>
            </div>
        </div>
    </div>
</div>



<hr class="my-4">

<div class="row mb-3">
    <label class="col-sm-2 fw-semibold text-black" for="phone">Fitur Toko Libur</label>
    <div class="col-sm-10 col-md-8">
        <div class="form-check form-switch">
            <input class="form-check-input check" type="checkbox" role="switch" id="flexSwitchCheckDefault"
                name="toko_libur" {{ $toko && $toko->toko_libur ? 'checked' : '' }}>


        </div>
        <p>Aktifkan Fitur Toko Libur agar Pembeli tidak dapat membuat pesanan. Pesanan yang ada tetap harus
            diselesaikan. Kamu akan tetap menerima permintaan pengembalian/pembatalan, mohon tetap membalas permintaan
            tersebut. Perubahan akan memerlukan waktu 1 jam.</p>
    </div>
</div>

<hr class="my-4">

<!-- save or cancel -->
<div class="row mb-3">
    <label for="" class="col-sm-2"></label>
    <div class="col-sm-10 col-md-8 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary-custom"><span><i></i></span> Simpan</button>
    </div>
</div>

</form>
