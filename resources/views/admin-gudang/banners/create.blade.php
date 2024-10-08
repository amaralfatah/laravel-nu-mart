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
    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">


    {{-- / Dropzone --}}
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.css" />

    <!-- Date Range Picker -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/moment/moment.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.css">

    <!-- / quill -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/typography.css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/editor.css" />
@endpush

@push('scripts')
    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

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
