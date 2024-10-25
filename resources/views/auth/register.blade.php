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

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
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
                        <label class="form-label" for="name">Nama</label>
                        <input type="text" id="name" class="form-control" name="name" placeholder="John"
                            autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input type="text" id="username" class="form-control" name="username" placeholder="john28"
                            autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email"
                            placeholder="Masukan email" />
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telpon</label>
                        <input type="text" class="form-control" id="phone" name="phone"
                            placeholder="Masukan email" />
                    </div>
                    <div class="form-password-toggle mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">Kata Sandi</label>
                        </div>
                        <div class="input-group input-group-merge">
                            <input type="password" id="password" class="form-control" name="password"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                    <div class="form-password-toggle mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>

                        </div>
                        <div class="input-group input-group-merge">
                            <input type="password" id="password_confirmation" class="form-control"
                                name="password_confirmation"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password_confirmation" />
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
