<div class="header-area container">
    <div class="container">
        <div
            class="header-content position-relative d-flex align-items-center justify-content-between"
        >
            <!-- Back Button -->
            <div class="back-button">
                <a href="{{ route($backRoute) }}" class="text-dark">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </div>

            <!-- Search Input -->
            <form
                action="{{ $action }}"
                method="GET"
                class="input-group ms-3 flex-grow-1"
            >
                <button
                    type="submit"
                    class="input-group-text border-end-0 bg-white"
                >
                    <i class="bi bi-search"></i>
                </button>
                <input
                    type="text"
                    name="query"
                    class="form-control border-start-0"
                    placeholder="Cari"
                    aria-label="Cari"
                    value="{{ request('query') }}"
                />
            </form>

            <!-- Navbar Content -->
            <div class="navbar-content-wrapper d-flex align-items-center">
                <a href="{{ route('user.carts') }}" class="text-dark">
                    <i class="bi bi-cart ms-3"></i>
                </a>
                <a
                    href="#"
                    class="bi bi-list ms-3 text-dark"
                    id="affanNavbarToggler"
                    style="font-size: 1.2rem"
                ></a>
            </div>
        </div>
    </div>
</div>
