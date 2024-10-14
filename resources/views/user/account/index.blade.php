@extends('user.layouts.app') @section('title', 'Dashboard') @push('styles')
<style></style>
@endpush @push('head-scripts') @endpush @section('content')

<div class="header-area container">
    <div class="container">
        <!-- Header Content -->
        <div
            class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
            <!-- Search Input -->
            <div class="input-group flex-grow-1">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari" />
            </div>

            <!-- Icon Group -->
            <div class="d-flex align-items-center ms-3">
                <i class="bi bi-bell text-dark"></i>
                <i class="bi bi-heart text-dark ms-3"></i>
                <a href="{{ route('user.carts') }}">
                    <i class="bi bi-cart text-dark ms-3"></i>
                </a>
            </div>
        </div>
        <!-- # Header End-->
    </div>
</div>

<div class="page-content-wrapper">
    <div class="container bg-white p-3 mb-5 rounded-lg shadow-sm">
        <h1>Account Page</h1>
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