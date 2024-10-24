<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path=".{{ asset('sneat') }}/assets" data-template="vertical-menu-template-free">

@include('layouts.sections.style')

<body>
    @include('sweetalert::alert')
    <!-- Content -->
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            @yield('content')
        </div>
    </div>
    <!-- / Content -->

    @include('layouts.sections.scripts')
</body>

</html>
