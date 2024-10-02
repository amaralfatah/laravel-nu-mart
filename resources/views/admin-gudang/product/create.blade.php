@extends('layouts.app')

@section('title', 'Tambah Produk - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Tambah Produk</h3>
        <div class="d-flex flex-column justify-content-center">
            <h4 class="fw-bold fs-4 mb-1 text-black">Informasi Produk</h4>
            <p class="mb-0">Masukan detail informasi produk</p>
        </div>
        <hr>

        <form action="{{ route('products.store') }}" id="formDropzone" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin-gudang.product.partials.form-control')
        </form>
    </div>
@endsection

@push('styles')
    <!-- / ckEditor -->
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.1.1/ckeditor5.css" />

    <!-- / select2js -->
    {{-- <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.css" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />

    {{-- / Dropzone --}}
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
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


    <!-- / https://medium.com/@eriktailor/laravel-10-dropzone-image-upload-with-other-form-fields-and-validation-3727ca08e746 -->
    <!-- / dropzone -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.7.2/min/dropzone.min.js"></script>

    <!-- / img produk -->

    <script>
        Dropzone.autoDiscover = false;

        /**
         * Setup dropzone
         */
        $('#formDropzone').dropzone({
            previewTemplate: $('#dzPreviewContainer').html(),
            url: '/form-submit',
            addRemoveLinks: true,
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 1,
            maxFiles: 9,
            acceptedFiles: '.jpeg, .jpg, .png, .gif',
            thumbnailWidth: 900,
            thumbnailHeight: 600,
            previewsContainer: "#previews",
            timeout: 0,
            init: function() {
                myDropzone = this;

                // when file is dragged in
                this.on('addedfile', function(file) {
                    updateFileCounter();
                    if (myDropzone.files.length > 9) {
                        myDropzone.removeFile(file); // Menghapus file jika lebih dari 9
                        alert('You can only upload a maximum of 9 files.');
                    }
                    $('.dropzone-drag-area').removeClass('is-invalid').next('.invalid-feedback').hide();
                });

                // Memperbarui counter ketika file dihapus
                this.on('removedfile', function(file) {
                    updateFileCounter(); // Update jumlah file
                });
            },
            success: function(file, response) {
                // hide form and show success message
                $('#formDropzone').fadeOut(600);
                setTimeout(function() {
                    $('#successMessage').removeClass('d-none');
                }, 600);
            }
        });

        // Fungsi untuk memperbarui counter file
        function updateFileCounter() {
            var count = myDropzone.files.length; // Jumlah file saat ini
            $('#fileCounter').text('Image ' + count + '/9'); // Update teks label
        }

        /**
         * Form on submit
         */
        $('#formSubmit').on('click', function(event) {
            event.preventDefault();
            var $this = $(this);

            // show submit button spinner
            $this.children('.spinner-border').removeClass('d-none');

            // validate form & submit if valid
            if ($('#formDropzone')[0].checkValidity() === false) {
                event.stopPropagation();

                // show error messages & hide button spinner    
                $('#formDropzone').addClass('was-validated');
                $this.children('.spinner-border').addClass('d-none');

                // if dropzone is empty show error message
                if (!myDropzone.getQueuedFiles().length > 0) {
                    $('.dropzone-drag-area').addClass('is-invalid').next('.invalid-feedback').show();
                }
            } else {

                // if everything is ok, submit the form
                myDropzone.processQueue();
            }
        });
    </script>

    <!-- / vidio produk -->
    <script>
        Dropzone.autoDiscover = false;

        var myVideoDropzone = new Dropzone('#videoPreviews', {
            previewTemplate: $('#dzVideoPreviewContainer').html(),
            url: '/video-submit', // Ganti dengan route yang sesuai
            addRemoveLinks: true,
            autoProcessQueue: false,
            maxFiles: 1,
            acceptedFiles: 'video/*',
            timeout: 0,
            init: function() {
                var dz = this;

                // Memperbarui counter ketika file ditambahkan
                this.on('addedfile', function(file) {
                    $('#videoCounter').text('Video 1/1'); // Mengupdate counter

                    // Menghapus file jika sudah ada 1 file
                    if (dz.files.length > 1) {
                        dz.removeFile(file); // Menghapus file yang baru ditambahkan
                        alert('You can only upload one video.');
                    }
                });

                // Memperbarui counter ketika file dihapus
                this.on('removedfile', function(file) {
                    $('#videoCounter').text('Video 0/1'); // Mengupdate counter
                });

                // Memproses queue saat submit
                $('#formSubmit').on('click', function(event) {
                    event.preventDefault();
                    if (dz.files.length === 0) {
                        alert('Please upload a video.');
                        return;
                    }
                    dz.processQueue();
                });
            },
        });
    </script>


    <!-- / select2js -->
    <script type="text/javascript">
        // Inisialisasi Select2
        $(document).ready(function() {
            $(".select2").select2({
                tags: true
            });
        });
    </script>

    <!-- / dynamic input variant -->
    <script type="text/javascript">
        const tidakAktif = document.getElementById('tidakAktif');
        const aktif = document.getElementById('aktif');
        const variantTableContainer = document.getElementById('variantTableContainer');
        const priceInputContainer = document.getElementById('priceInputContainer');
        const closeVariantButton = document.getElementById('closeVariantButton')

        // Event listener untuk radio button
        document.querySelectorAll('input[name="variant"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                if (this.value === 'on') {
                    variantTableContainer.style.display = 'block';
                    priceInputContainer.style.display = 'none';
                } else {
                    variantTableContainer.style.display = 'none';
                    priceInputContainer.style.display = 'flex';
                }
            });
        });

        // Event listener untuk tombol close (X)
        closeVariantButton.addEventListener('click', function() {
            // Kosongkan semua input di dalam tabel varian
            const variantInputs = document.querySelectorAll('#dynamicTable input');
            variantInputs.forEach(input => {
                input.value = '';
            });

            // Set radio button ke "Tidak Aktif"
            tidakAktif.checked = true;

            // Sembunyikan tabel varian dan tampilkan input harga
            variantTableContainer.style.display = 'none';
            priceInputContainer.style.display = 'flex';
        });


        // dinamis input

        var i = 0;
        $("#add").click(function() {
            ++i;

            $("#dynamicTable").append('<tr><td><input type="text" name="varian[' + i +
                '][nama]" placeholder="Nama varian" class="form-control" /></td><td><input type="text" name="varian[' +
                i +
                '][harga_beli]" placeholder="Harga beli" class="form-control" /></td><td><input type="text" name="varian[' +
                i +
                '][harga_jual]" placeholder="Harga jual" class="form-control" /></td><td><input type="number" name="varian[' +
                i +
                '][stok]" placeholder="Stok" class="form-control" /></td><td><input type="text" name="varian[' +
                i +
                '][kode_varian]" placeholder="Kode varian" class="form-control" /></td><td><button type="button" class="btn btn-danger remove-tr">Remove</button></td></tr>'
            );

        });

        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
        });
    </script>
@endpush
