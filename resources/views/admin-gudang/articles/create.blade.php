@extends('layouts.app')

@section('title', 'Tambah Artikel - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Tambah Artikel</h3>
        <hr>

        {{-- @component('components.alert', [
    'type' => 'danger',
    'message' => 'Waduhhh isi semua bro!',
])
        @endcomponent --}}

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admingudang.pengaturan.konten.post') }}" id="formDropzone" enctype="multipart/form-data"
            method="POST">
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
        // Inisialisasi Quill editor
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

    <script>
        // Fungsi untuk menghasilkan slug secara otomatis
        function generateSlug() {
            const title = document.getElementById('title').value;
            const slug = title
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '') // Menghapus karakter yang tidak diperlukan
                .replace(/\s+/g, '-') // Mengubah spasi menjadi tanda "-"
                .replace(/-+/g, '-'); // Menghindari "-" berulang

            document.getElementById('slug').value = slug;
        }
    </script>

    <script>
        // Fungsi untuk mengambil konten hanya dari elemen <p>
        function syncDescription() {
            const paragraphs = document.querySelectorAll('.ql-editor p'); // Ambil semua elemen <p> di editor
            let content = Array.from(paragraphs) // Ubah NodeList menjadi array
                .map(paragraph => paragraph.innerText) // Ambil teks dalam setiap <p>
                .join('\n'); // Gabungkan teks dari setiap <p> dengan pemisah baris

            document.getElementById('descriptionInput').value = content.trim(); // Simpan ke input hidden
        }

        // Event listener untuk perubahan teks di editor Quill
        quill.on('text-change', function() {
            syncDescription(); // Sinkronisasi setiap kali ada perubahan
        });

        // Validasi form saat submit untuk memastikan deskripsi sudah tersinkron
        document.querySelector('form').addEventListener('submit', function(e) {
            syncDescription(); // Pastikan deskripsi diperbarui sebelum submit
        });
    </script>
@endpush
