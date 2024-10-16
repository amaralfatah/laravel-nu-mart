@extends('user.layouts.app') @section('title', 'Pengaturan Akun') @push('styles')
<style>
</style>
@endpush @push('head-scripts')
@endpush @section('content')

<x-user-header-back-title title="Pengaturan Akun" backUrl="{{ route('user.accounts') }}" />

<div class="container custom-container">
    <div class="d-flex flex-column">
        <!-- Profil Saya -->
        <a href="{{ route('user.accounts.edit-passwords') }}" class="text-decoration-none text-dark border-bottom">
            <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                <div class="d-flex align-items-center">
                    <i class="bi bi-lock me-3 text-dark" style="font-size: 1.5rem;"></i>
                    <span>Ganti Kata Sandi</span>
                </div>
                <i class="bi bi-chevron-right text-dark"></i>
            </li>
        </a>

        <!-- Transaksi -->
        <a href="{{ route('user.addresses') }}" class="text-decoration-none text-dark border-bottom">
            <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                <div class="d-flex align-items-center">
                    <i class="bi bi-geo-alt me-3 text-dark" style="font-size: 1.5rem;"></i>
                    <span>Daftar Alamat</span>
                </div>
                <i class="bi bi-chevron-right text-dark"></i>
            </li>
        </a>

        <!-- Keranjang -->
        <a href="{{ route('user.accounts.edit-bank-accounts') }}" class="text-decoration-none text-dark border-bottom">
            <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                <div class="d-flex align-items-center">
                    <i class="bi bi-credit-card me-3 text-dark" style="font-size: 1.5rem;"></i>
                    <span>Rekening Bank</span>
                </div>
                <i class="bi bi-chevron-right text-dark"></i>
            </li>
        </a>

    </div>
</div>


@endsection @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let history = JSON.parse(localStorage.getItem('navigation_history')) || [];
        let currentUrl = window.location.href;

        // Cek apakah URL saat ini sudah ada di bagian paling akhir history
        if (!history.length || history[history.length - 1] !== currentUrl) {
            history.push(currentUrl); // Tambahkan URL saat ini
            localStorage.setItem('navigation_history', JSON.stringify(history));
        }
    });
</script>
@endpush
