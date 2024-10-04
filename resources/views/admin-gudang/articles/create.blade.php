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
    <!-- / ckEditor -->
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.1.1/ckeditor5.css" />

    <!-- / select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- / Dropzone --}}
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.css" />
@endpush

@push('scripts')
    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <!-- / ckEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/43.1.1/ckeditor5.umd.js"></script>
    <script>
        const {
            ClassicEditor,
            Essentials,
            Bold,
            Italic,
            Font,
            Paragraph
        } = CKEDITOR;

        ClassicEditor
            .create(document.querySelector('#description'), {
                plugins: [Essentials, Bold, Italic, Font, Paragraph],
                toolbar: [
                    'undo', 'redo', '|', 'bold', 'italic', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                ],

            })
            .then( /* ... */ )
            .catch( /* ... */ );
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
