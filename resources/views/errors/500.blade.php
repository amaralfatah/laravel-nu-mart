@extends('errors.layouts.app')
@section('title', 'Page Not Found - Nu Mart')
@section('content')
    <div class="container-xxl container-p-y">
        <div class="misc-wrapper">
            <div class="mt-6">
                <img src="{{ asset('sneat') }}/assets/img/illustrations/500-internal-server.jpg" alt="page-misc-error-light"
                    width="500" class="img-fluid" data-app-light-img="illustrations/page-misc-error-light.png"
                    data-app-dark-img="illustrations/page-misc-error-dark.png">
            </div>
            <a href="{{ url()->previous() }}" class="btn btn-primary-custom">Kembali</a>
        </div>
    </div>
@endsection
