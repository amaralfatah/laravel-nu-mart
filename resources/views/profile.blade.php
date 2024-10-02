@extends('layouts.app')
@section('title', 'Edit Profil - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Edit Profil</h3>
        </div>
        <div class="card mt-4">
            <div class="card-body">

                <!-- / foto profile -->
                <div class="row mb-4">
                    <label class="col-sm-2 fw-semibold text-black" for="name">Nama</label>
                    <div class="col-sm-10 col-md-8">
                        <div class="d-flex align-items-start align-items-sm-center gap-3 pb-4 border-bottom">
                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="user-avatar"
                                class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                            <div class="button-wrapper">
                                <label for="upload" class="btn btn-primary me-3 mb-4" tabindex="0">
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
                    <label class="col-sm-2 fw-semibold text-black" for="name">Nama</label>
                    <div class="col-sm-10 col-md-8">
                        <input type="text" class="form-control" id="name" name="name" value="Fahmy Fauzi">
                    </div>
                </div>

                <!-- / pilih Peran -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="role">Peran</label>
                    <div class="col-sm-10 col-md-8">
                        <input type="text" class="form-control" id="role" name="role" value="Admin Gudang"
                            readonly>
                    </div>
                </div>

                <!-- / email pengguna -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="email">Alamat Email</label>
                    <div class="col-sm-10 col-md-8">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text" id="email"><i data-feather="mail"></i></span>
                            <input type="text" class="form-control" aria-label="nu-mart@example.com"
                                aria-describedby="email" value="fahmyfauzii@gmail.com">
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

                <!-- / password pengguna -->
                <div class="row mb-3 mt-5">
                    <label class="col-sm-2 fw-semibold text-black" for="password">kata Sandi</label>
                    <div class="col-sm-10 col-md-8 form-password-toggle">
                        <div class="input-group input-group-merge">
                            <input type="password" id="password" class="form-control" name="password"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                </div>

                <!-- / password confirmation pengguna -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="password_confirmation">Konfirmasi Kata
                        Sandi</label>
                    <div class="col-sm-10 col-md-8 form-password-toggle">
                        <div class="input-group input-group-merge">
                            <input type="password" id="password_confirmation" class="form-control"
                                name="password_confirmation"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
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

        </div>
    </div>
@endsection

@push('styles')
    <!-- / select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush

@push('scripts')
    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/pages-account-settings-account.js"></script>

    <!-- / datepicker -->
    <script>
        $(document).ready(function() {
            $(".js-example-templating").select2({
                templateResult: formatState,
                theme: 'bootstrap-5'
            });

            // Fungsi untuk menampilkan opsi dengan atau tanpa gambar
            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                if (imageUrl) {
                    // Jika ada gambar, tampilkan gambar dan teks
                    var $state = $(
                        '<span><img src="' + imageUrl + '" class="rounded-circle" width="30px" /> ' +
                        state.text + '</span>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }
        });
    </script>
@endpush
