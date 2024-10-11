<!-- resources/views/components/user-header-back-title.blade.php -->
<div class="header-area container" id="headerArea">
    <div class="container">
        <!-- Header Content-->
        <div
            class="header-content position-relative d-flex align-items-center justify-content-between"
        >
            <!-- Back Button-->
            <div class="back-button p-2">
                <a href="{{ $backUrl }}" class="text-dark">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </div>
            <!-- Page Title-->
            <div class="page-heading flex-grow-1 p-2">
                <h6 class="mb-0">{{ $title }}</h6>
            </div>
        </div>
    </div>
</div>
