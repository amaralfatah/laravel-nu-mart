<!-- resources/views/components/user-header-back-title.blade.php -->
<div class="header-area container" id="headerArea">
    <div class="container">
        <!-- Header Content-->
        <div class="header-content position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button p-2">
                <a href="{{ $backUrl ?? '#' }}" @if ($onClick) onclick="{{ $onClick }}" @endif
                    class="text-dark fw-bold">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </div>
            <!-- Page Title-->
            <div class="page-heading p-2 ">
                <span class="fs-6 fw-bold">{{ $title }}</span>
            </div>

            <div class="back-button p-2">
                <a href="#" class="text-dark">
                    <i class="bi bi-chevron-left" hidden></i>
                </a>
            </div>
        </div>
    </div>
</div>
