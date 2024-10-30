<div class="header-area container">
    <div class="container">
        <div class="header-content position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button -->
            <div class="back-button">
                <a class="text-dark" href="{{ $href }}">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </div>

            <!-- Search Input -->
            <form class="input-group flex-grow-1 ms-3" action="{{ $action }}" method="GET">
                <button class="input-group-text border-end-0 bg-white" type="submit">
                    <i class="bi bi-search"></i>
                </button>
                <input class="form-control border-start-0" name="query" type="text" value="{{ request('query') }}"
                    aria-label="Cari" placeholder="Cari" />
            </form>

            <!-- Navbar Content -->
            <div class="navbar-content-wrapper d-flex align-items-center">
                <a class="text-dark" href="{{ route('user.cart.index') }}">
                    <i class="bi bi-cart ms-3"></i>
                </a>
            </div>
        </div>
    </div>
</div>
