@extends('user.layouts.sub-app') @section('title', 'Ganti Kata Sandi') @push('styles')
<style>
</style>
@endpush @push('head-scripts')
@endpush @section('content')

<x-user-header-back-title title="Ganti Kata Sandi" backUrl="{{ route('user.accounts.settings') }}" />

<form action="#" class="container custom-container d-flex flex-column gap-3 pb-3">

    <div class="form-group">
        <label class="form-label text-dark fw-bold" for="password">Kata saat ini*</label>
        <input class="form-control" type="password" placeholder="***********">
        <a href="#" id="passwordHelp" class="form-text d-flex justify-content-end text-primary">Lupa kata
            sandi?</a>
    </div>
    <div class="form-group">
        <label class="form-label text-dark fw-bold" for="password">Kata sandi baru</label>
        <input class="form-control" type="password" placeholder="Buat kata sandi baru">
    </div>
    <div class="form-group">
        <label class="form-label text-dark fw-bold" for="password">Konfirmasi Kata Sandi</label>
        <input class="form-control" type="password" placeholder="Konfirmasi kata sandi">
    </div>
    <div class="flex-grow-1"> </div>
    <button class="btn btn-primary rounded-lg w-100" type="submit">Simpan Perubahan</button>

</form>


@endsection @push('scripts')
@endpush
