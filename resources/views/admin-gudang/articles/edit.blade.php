@extends('layouts.app')

@section('title', 'Edit Artikel - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Edit Artikel</h3>
        <hr>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admingudang.pengaturan.konten.edit', $konten->id) }}" enctype="multipart/form-data"
            method="POST">
            @csrf
            @method('PUT')
            @include('admin-gudang.articles.partials.edit-form-control', ['konten' => $konten])
        </form>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/quill/typography.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/quill/editor.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('sneat/assets/vendor/libs/select2/select2.min.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/quill/quill.js') }}"></script>
    <script>
        const quill = new Quill('#description', {
            theme: 'snow'
        });

        quill.on('text-change', function() {
            const html = quill.root.innerHTML;
            document.getElementById('quill_html').value = html;
        });

        $(document).ready(function() {
            $('.js-example-basic-single').select2({
                theme: 'bootstrap-5'
            });
        });

        function generateSlug() {
            const title = document.getElementById('title').value;
            const slug = title.toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            document.getElementById('slug').value = slug;
        }
    </script>

    <script>
        function previewImage(event) {
            const input = event.target;
            const file = input.files[0]; // Mendapatkan file yang dipilih

            if (file) {
                const reader = new FileReader(); // Membaca file

                reader.onload = function(e) {
                    const newThumbnail = document.getElementById('newThumbnail');
                    newThumbnail.src = e.target.result; // Menampilkan preview
                    newThumbnail.style.display = 'block'; // Tampilkan gambar baru

                    // Sembunyikan thumbnail lama jika ada
                    const currentThumbnail = document.getElementById('currentThumbnail');
                    if (currentThumbnail) {
                        currentThumbnail.style.display = 'none';
                    }
                };

                reader.readAsDataURL(file); // Membaca file sebagai URL
            }
        }
    </script>
@endpush
