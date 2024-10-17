<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

@include('layouts.sections.style')

<body>
    @include('sweetalert::alert')
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('layouts.sections.sidebar')
            <div class="layout-page">
                @include('layouts.sections.navbar')
                <div class="content-wrapper">
                    @yield('content')

                </div>
                @include('layouts.sections.footer')
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    @include('layouts.sections.scripts')

</body>

</html>
