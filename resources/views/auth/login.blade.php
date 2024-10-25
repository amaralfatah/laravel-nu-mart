@extends('layouts.auth')
@section('title', 'Login - Nu Mart')
@php
    $rememberDeviceDecoded = isset($rememberDevice) ? json_decode($rememberDevice) : null;
@endphp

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
                            <img src="{{ asset('assets/images/logo-koperasi.png') }}" width="200px"
                                alt="logo koperasi nahdatul ulama">
                        </span>
                    </a>
                </div>
                <!-- /Logo -->
                <div class="text-center">
                    @if (session('success'))
                        <h3 class="fw-bold mb-2 text-primary">{{ session('success') }}</h3>
                    @else
                        <h3 class="fw-bold mb-2">Selamat Datang Kembali</h3>
                    @endif

                    <p class="mb-4">Silahkan Masuk Ke Akun Anda</p>
                </div>

                <form id="formAuthentication" class="mb-3" action="{{ route('login.process') }}" method="POST">
                    @csrf
                    @if ($errors->any())
                        <div class="alert alert-danger mt-3">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email"
                            value="{{ $rememberDeviceDecoded ? $rememberDeviceDecoded->email : '' }}"
                            placeholder="Masukan email" autofocus />
                    </div>
                    <div class="form-password-toggle mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">Kata Sandi</label>
                            <a href="{{ route('forgotPassword.index') }}" class="text-primary-custom text-decoration-none">
                                <small>Lupa Kata Sandi?</small>
                            </a>
                        </div>
                        <div class="input-group input-group-merge">
                            <input type="password" id="password" class="form-control" name="password"
                                value="{{ $rememberDeviceDecoded ? $rememberDeviceDecoded->password : '' }}"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="remember_device"
                                {{ $rememberDevice ? 'checked' : '' }} />
                            <label class="form-check-label" for="remember-me"> Ingat Saya </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary-custom d-grid w-100" type="submit">Masuk</button>
                    </div>
                    <div class="text-center">
                        <div style="text-align: center; border: none; display: flex; align-items: center;" class="mb-3">
                            <hr style="flex-grow: 1; border: 1px solid green; margin: 0 10px;">
                            <span>Atau</span>
                            <hr style="flex-grow: 1; border: 1px solid green; margin: 0 10px;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <a href="{{ route('register.index') }}" class="btn btn-danger d-grid w-75 mx-auto"
                            type="submit">Buat Akun</a>
                    </div>
                    <p class="text-center fw-light ">
                        <a href="{{ url('/') }}" class="fw-bold text-primary-custom" style="color: grey">Lewati</a>
                    </p>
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
