@extends('layouts.app')
@section('title', 'Tambah Pengguna - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Detail Pengguna</h3>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="user-avatar"
                            class="d-block  rounded-circle" width="100px">
                    </div>
                </div>
                <!-- / nama pengguna -->
                <div class="row mb-3">
                    <label class="col-sm-2 fw-semibold text-black" for="name">Nama</label>
                    <div class="col-sm-10 col-md-8">
                        <input type="text" class="form-control" id="name" name="name" value="Fahmy Fauzi"
                            readonly>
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
                                aria-describedby="email" readonly value="fahmyfauzii@gmail.com">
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
                                aria-describedby="phone" readonly>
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
                                <label class="form-label" for="provinsi">Provinsi</label>
                                <input type="text" id="provinsi" class="form-control" value="Jawabarat" readonly>
                            </div>
                            <!-- / kabupaten -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="kabupaten">Kabupaten</label>
                                <input type="text" id="kabupaten" class="form-control" value="Purwakarta" readonly>
                            </div>
                            <!-- / provinsi -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="provinsi">Kecamatan</label>
                                <input type="text" id="provinsi" class="form-control" value="Pesawahan" readonly>
                            </div>
                            <!-- / kabupaten -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="kabupaten">Kelurahan</label>
                                <input type="text" id="kabupaten" class="form-control" value="Pesawahan Kidul" readonly>
                            </div>

                            <!-- / kabupaten -->
                            <div class="col mb-3">
                                <label class="form-label" for="kode_pos">Kode Pos</label>
                                <input type="text" id="kode_pos" class="form-control" value="123456" readonly>
                            </div>
                        </div>

                        <textarea name="alamat_detail" rows="4" class="form-control" readonly>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Molestias, quia!</textarea>

                    </div>

                </div>
            </div>

            <hr class="my-4">
            <!-- / save or cancel -->
            <div class="row mb-3">
                <label for="" class="col-sm-2"></label>
                <div class="col-sm-10 col-md-10 d-flex justify-content-start">
                    <a href="{{ route('users.index') }}" type="button" class="btn btn-secondary me-2"><span><i
                                data-feather="arrow-left"></i></span> Kembali</a>
                </div>
            </div>

        </div>
    </div>
@endsection
