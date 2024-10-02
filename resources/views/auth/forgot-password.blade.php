@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi - Nu Mart')

@section('content')
    <!-- Forgot Password -->
    <div class="authentication-inner py-4">
        <!-- Forgot Password -->
        <div class="card">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <img src="{{ asset('assets') }}/images/image-lupa-kata-sandi.png" alt="">
                </div>
                <!-- /Logo -->
                <div class="text-center">
                    <h3 class="fw-bold mb-2">Lupa Kata Sandi?</h3>
                    <p class="mb-4">Masukan Email yang terdaftar untuk mengatur ulang kata sandi</p>
                </div>
                <form id="formAuthentication" class="mb-3" action="#!" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="Enter your email" autofocus />
                    </div>
                    <div class="d-flex justify-content-between">
                        <p>Tidak menerima email?</p>
                        <a href="#!" class="text-decoration-none text-primary-custom">Kirim ulang tautan</a>
                    </div>
                    <button class="btn btn-primary-custom d-grid w-100">Dapatkan tautan</button>
                </form>
                <div class="text-center">
                    <a href="{{ route('login.index') }}"
                        class="d-flex align-items-center justify-content-center text-decoration-none text-primary-custom">
                        <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
                        Kembali ke login
                    </a>
                </div>
            </div>
        </div>
        <!-- /Forgot Password -->
    </div>
    <!-- Forgot Password -->
@endsection

@push('styles')
    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush
