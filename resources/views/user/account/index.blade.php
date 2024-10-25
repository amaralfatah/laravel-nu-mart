@extends('user.layouts.app') @section('title', 'Akun') @push('styles')
<style>
    .hover-effect:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease-in-out;
    }

    a:hover {
        text-decoration: none;
    }
</style>
@endpush @push('head-scripts')
@endpush @section('content')

<div class="header-area container">
    <div class="container">
        <div class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button -->
            {{-- <i class="bi bi-chevron-left" style="font-size: 1.5rem;"></i> --}}
            <div></div>

            <!-- Title -->
            <h5 class="mb-0 text-center" style="flex-grow: 1;">Akun</h5>

            <!-- Notification Icon -->
            {{-- <a href="{{ route('user.notifications') }}"><i class="bi bi-bell" style="font-size: 1.5rem;"></i></a> --}}
        </div>
    </div>
</div>



<div class="page-content-wrapper">
    <div class="container bg-white p-0  px-3" style="min-height: 90vh;">
        <div class="d-flex flex-column">
            <!-- Profil Saya -->
            <a href="{{ route('user.accounts.edit') }}" class="text-decoration-none text-dark border-bottom">
                <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person me-3 text-dark" style="font-size: 1.5rem;"></i>
                        <span>Profil Saya</span>
                    </div>
                    <i class="bi bi-chevron-right text-dark"></i>
                </li>
            </a>

            <!-- Transaksi -->
            <a href="{{ route('user.transactions') }}" class="text-decoration-none text-dark border-bottom">
                <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-receipt me-3 text-dark" style="font-size: 1.5rem;"></i>
                        <span>Transaksi</span>
                    </div>
                    <i class="bi bi-chevron-right text-dark"></i>
                </li>
            </a>

            <!-- Keranjang -->
            <a href="{{ route('user.carts') }}" class="text-decoration-none text-dark border-bottom">
                <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cart me-3 text-dark" style="font-size: 1.5rem;"></i>
                        <span>Keranjang</span>
                    </div>
                    <i class="bi bi-chevron-right text-dark"></i>
                </li>
            </a>

            <!-- Favorit -->
            <a href="{{ route('user.favorites') }}" class="text-decoration-none text-dark border-bottom">
                <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-heart me-3 text-dark" style="font-size: 1.5rem;"></i>
                        <span>Favorit</span>
                    </div>
                    <i class="bi bi-chevron-right text-dark"></i>
                </li>
            </a>

            <!-- Pengaturan Akun -->
            <a href="{{ route('user.accounts.settings') }}" class="text-decoration-none text-dark border-bottom">
                <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-gear me-3 text-dark" style="font-size: 1.5rem;"></i>
                        <span>Pengaturan Akun</span>
                    </div>
                    <i class="bi bi-chevron-right text-dark"></i>
                </li>
            </a>

            <!-- Keluar -->
            <a href="/logout" class="text-decoration-none">
                <li class=" d-flex justify-content-between align-items-center py-3 hover-effect">
                    <div class="d-flex align-items-center text-danger">
                        <i class="bi bi-power me-3" style="font-size: 1.5rem;"></i>
                        <span>Keluar</span>
                    </div>
                </li>
            </a>
        </div>
    </div>


</div>

</div>

@endsection @push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
</script>
@endpush
