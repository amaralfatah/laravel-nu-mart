@extends('user.layouts.sub-app') @section('title', 'Rekening Bank') @push('styles')
<style>
</style>
@endpush @push('head-scripts')
@endpush @section('content')

<x-user-header-back-title title="Ganti Kata Sandi" backUrl="{{ route('user.accounts.settings') }}" />

<form action="#" class="container custom-container d-flex flex-column gap-3 pb-3">

    <div class="form-group">
        <label class="form-label text-dark fw-bold" for="password">Nomor Kartu</label>
        <input class="form-control">
    </div>

    <div class="d-flex flex-row gap-3">
        <div class="form-group">
            <label class="form-label text-dark fw-bold" for="password">BB/TT</label>
            <input class="form-control" type="text">
        </div>
        <div class="form-group">
            <label class="form-label text-dark fw-bold" for="password">CVV</label>
            <input class="form-control" type="text">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label text-dark fw-bold" for="password">Nama di Kartu</label>
        <input class="form-control">
    </div>

    <div class="flex-grow-1"> </div>
    <button class="btn btn-primary rounded-lg w-100" type="submit">Simpan Perubahan</button>

</form>


@endsection @push('scripts')
@endpush
