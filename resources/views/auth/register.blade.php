@extends('layouts.auth')
@section('title', 'Register - Nu Mart')

@section('content')

    <!-- Login -->
    <div class="authentication-inner">
        <!-- Register -->
        <div class="card">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <a href="index.html" class="app-brand-link gap-2">
                        <span class="app-brand-logo demo">
                            <img src="{{ asset('assets/images/logo-koperasi.png') }}" width="250px"
                                alt="logo koperasi nahdatul ulama">
                        </span>
                    </a>
                </div>
                <!-- /Logo -->
                <div class="text-center">
                    <h3 class="fw-bold mb-2">Selamat Datang</h4>
                        <p class="mb-4">Silahkan daftar terlebih dahulu</p>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="formAuthentication" class="mb-3" action="{{ route('register.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="name" value="{{ old('name') }}" class="form-control" name="name"
                            placeholder="Masukan nama lengkap" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" id="username" value="{{ old('username') }}" class="form-control"
                            name="username" placeholder="Masukan username" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="email" value="{{ old('email') }}" name="email"
                            placeholder="Masukan email" required />
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telpon <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="phone" name="phone" value="{{ old('phone') }}"
                            placeholder="Masukan nomor telpon" required />
                    </div>
                    <div class="form-password-toggle mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">Kata Sandi <span class="text-danger">*</span></label>
                        </div>
                        <div class="input-group input-group-merge">
                            <input type="password" id="password" class="form-control" name="password"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" required />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                    <div class="form-password-toggle mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi <span
                                    class="text-danger">*</span></label>

                        </div>
                        <div class="input-group input-group-merge">
                            <input type="password" id="password_confirmation" class="form-control"
                                name="password_confirmation"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password_confirmation" required />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary-custom d-grid w-100" type="submit">Daftar</button>
                    </div>
                    <p class="text-center fw-light ">Sudah mempunyai akun? <a href="{{ route('login.index') }}"
                            class="fw-bold text-primary-custom">Masuk</a>
                </form>
            </div>
        </div>
        <!-- /Register -->
    </div>
    <!-- /Login -->
@endsection

@push('styles')
    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush
