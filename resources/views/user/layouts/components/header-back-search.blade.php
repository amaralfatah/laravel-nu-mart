<div class="container header-demo-bg shadow-sm p-2">
    <div class="container">
        <div
            class="header-content header-style-two position-relative d-flex align-items-center justify-content-between"
        >
            <div class="back-button">
                <a href="{{ route('user.dashboard') }}" class="text-dark">
                    <i class="bi bi-chevron-left" style="font-size: 24px"></i>
                </a>
            </div>

            <div
                class="input-group ms-3"
                style="max-width: 100%; max-height: 100%"
            >
                <span class="input-group-text border-end-0 bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="text"
                    class="form-control border-start-0"
                    placeholder="Cari"
                    aria-label="Cari"
                />
            </div>

            <div class="navbar-content-wrapper d-flex align-items-center">
                <div class="d-flex align-items-center">
                    <a
                        href="#"
                        class="bi bi-cart ms-3 text-dark"
                        style="font-size: 24px"
                    ></a>
                    <a
                        href="#"
                        class="bi bi-list ms-3 text-dark"
                        style="font-size: 24px"
                        id="affanNavbarToggler"
                    ></a>
                </div>
            </div>
        </div>
    </div>
</div>
