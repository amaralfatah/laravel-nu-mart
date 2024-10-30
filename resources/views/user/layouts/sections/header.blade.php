<div class="header-area container">
    <div class="container">
        <!-- Header Content -->
        <div class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
            <!-- Search Input -->
            <div class="input-group flex-grow-1">
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input class="form-control border-start-0" type="text" aria-label="Cari" placeholder="Cari" />
            </div>

            <!-- Icon Group -->
            <div class="d-flex align-items-center ms-3">
                <a class="bi bi-bell text-dark" href="{{ route('user.notifications') }}"></a>
                <a class="bi bi-heart text-dark ms-3" href="{{ route('user.favorites') }}"></a>
                <a href="{{ route('user.cart.index') }}">
                    <i class="bi bi-cart text-dark ms-3"></i>
                </a>
            </div>
        </div>
        <!-- # Header End-->
    </div>
</div>
