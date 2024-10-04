@extends('layouts.app')

@section('title', 'Tambah Banner - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Tambah Banner</h3>
        <hr>

        @component('components.alert', [
            'type' => 'danger',
            'message' => 'Waduhhh isi semua bro!',
        ])
        @endcomponent
        <form action="#!" enctype="multipart/form-data" method="POST">
            @csrf
            @include('admin-gudang.banners.partials.form-control')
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

    <!-- Date Range Picker -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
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
            $('.js-example-basic-hide-search-multi').select2({
                templateResult: formatState,
                templateSelection: formatState, //gambar
                closeOnSelect: false,
                theme: 'bootstrap-5'
            });

            $('.js-example-basic-hide-search-multi').on('select2:opening select2:closing', function(event) {
                var $searchfield = $(this).parent().find('.select2-search__field');
                $searchfield.prop('disabled', true);
            });

            // Fungsi untuk menampilkan opsi dengan atau tanpa gambar
            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                if (imageUrl) {
                    // Jika ada gambar, tampilkan gambar dan teks
                    var $state = $(
                        '<div class="d-flex justify-content-start align-items-center text-nowrap">' +
                        '<div class="avatar-wrapper">' +
                        '<div class="avatar avatar-sm me-3">' +
                        '<img src="' + imageUrl + '" alt="' + state.text +
                        '" class="rounded-2" width="30px" />' +
                        '</div>' +
                        '</div>' +
                        '<div class="d-flex flex-column">' +
                        '<h6 class="text-heading mb-0">' + state.text +
                        '</div>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }
        });
    </script>



    <!-- Date Range Picker -->
    <script>
        $(function() {
            $('input[name="masa_berlaku"]').daterangepicker({
                timePicker: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(32, 'hour'),
                locale: {
                    format: 'DD/MM/YYYY HH:mm'
                }
            });
        });
    </script>
@endpush
