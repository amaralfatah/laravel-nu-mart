@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi - Nu Mart')

@section('content')
    <!-- Reset Password -->
    <div class="authentication-inner py-4">
        <!-- Reset Password -->
        <div class="card">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <img src="{{ asset('assets') }}/images/image-reset-password.png" alt="">
                </div>
                <!-- /Logo -->
                <div class="text-center">
                    <h3 class="fw-bold mb-2">Atur ulang kata sandi</h4>
                        <p class="mb-4">Harap gunakan kombinasi huruf kapital, angka dan simbol</p>
                </div>
                <form id="formAuthentication" class="mb-3" action="{{ route('resetPassword.process', $token) }}" method="POST">
                    @csrf
                    @if (Session::has('message'))
                        @component('components.alert', [
                            'message'   =>  Session::get('message'),
                            'type'      => 'success'
                        ]);
                        @endcomponent
                    @endif
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            @component('components.alert', [
                                'message'   =>  $error,
                                'type'      => 'danger'
                            ]);
                            @endcomponent
                        @endforeach
                    @endif
                    <div class="form-password-toggle mb-3">
                        <label class="form-label" for="password">Kata Sandi Baru</label>
                        <div class="input-group input-group-merge">
                            <input type="password" value="{{ old('password') }}" id="password" class="form-control" name="password"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                    <div class="form-password-toggle mb-3">
                        <label class="form-label" for="password-confirm">Konfirmasi Kata Sandi </label>
                        <div class="input-group input-group-merge">
                            <input type="password" value="{{ old('password-confirm') }}" id="password-confirm" class="form-control" name="password-confirm"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password-confirm" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                    </div>
                    <button class="btn btn-primary-custom d-grid w-100">Simpan</button>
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
        <!-- /Reset Password -->
    </div>
    <!-- Reset Password -->
@endsection

@push('styles')
    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush
