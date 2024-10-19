@extends('layouts.app')

@section('title', 'Tambah Artikel - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Tambah Artikel</h3>
        <hr>

        @component('components.alert', [
            'type' => 'danger',
            'message' => 'Waduhhh isi semua bro!',
        ])
        @endcomponent
        {{-- <form action="{{ route('articles.store') }}" id="formDropzone" method="POST" enctype="multipart/form-data"> --}}
        <form action="#!" enctype="multipart/form-data" method="POST">
            @csrf
            @include('admin-gudang.articles.partials.form-control')
        </form>
    </div>
@endsection

@push('styles')
    <!-- / quill -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/typography.css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/editor.css" />

    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">

    {{-- / Dropzone --}}
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.css" />
@endpush

@push('scripts')
    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>

    <!-- / quill -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/quill/quill.js"></script>
    <script>
        const quill = new Quill('#description', {
            theme: 'snow'
        });
    </script>

    <!-- / dropzone -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/forms-file-upload.js"></script>


    <!-- / select2js -->
    <script type="text/javascript">
        // Inisialisasi Select2
        $(document).ready(function() {
            $('.js-example-basic-single').select2({
                theme: 'bootstrap-5'
            });
        });
    </script>
@endpush
