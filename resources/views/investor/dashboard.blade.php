@extends('layouts.app')
@section('title', 'Dashboard - Nu Mart')

@section('content')
    <!-- / Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- / statistik -->
        <div class="row g-6 mb-3">
            <h3 class="fw-bold fs-1 text-black">Selamat datang kembali, Fahmy</h3>
            <div class="col mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pendapatan Investor</h5>
                        <h2 class="card-text fs-1 fw-bold text-black">Rp 500.000.000</h2>
                        <p>bulan ini</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- / statistik -->

        <!-- card withdraw -->
        <div class="card mb-5">
            <h5 class="card-header">Withdraw</h5>
            <div class="card-body">
                <form action="{{ route('supplier.withdraw') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="rekening">Rekening Bank</label>
                        <select class="form-select js-example-templating" id="rekening"
                            aria-label="Default select example">
                            <option selected>Pilih Rekening</option>
                            <option value="Dana 08212345678 Asep">Dana 08212345678 Asep</option>
                            <option value="BCA 2345678 Feri">BCA 2345678 Asep</option>
                            <option value="BCA 2345678 Feri">BNI 2345678 Asep</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nominal">Nominal</label>
                        <div class="input-group" id="nominal">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control rupiah-input" placeholder="Maksimal Potongan"
                                aria-label="rupiah" aria-describedby="nominal" name="rupiah_diskon" id="nominal">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="catatan">Catatan</label>
                        <textarea class="form-control" id="catatan" rows="3"></textarea>
                    </div>
                    <button type="button" class="btn btn-primary-custom w-100">Request Withdraw</button>
                </form>
            </div>
        </div>
    </div>
    <!-- / Content -->
@endsection

@push('styles')
    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <script>
        $(document).ready(function() {
            // select2
            $(".js-example-templating").select2({
                templateResult: formatState, // Format dropdown
                templateSelection: formatSelection, // Format opsi yang terpilih
                theme: 'bootstrap-5'
            });

            // Event listener untuk filter berdasarkan supplier
            $('#collection-filter').on('change', function() {
                var collection = $(this).val();

                if (collection) {
                    table.column(2).search(collection).draw();
                } else {
                    table.column(2).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                // Cek apakah opsi adalah produk atau user (misalnya berdasarkan nilai ID atau value)
                var isProduct = $(state.element).data('type') ===
                    'product'; // Atur berdasarkan tipe (produk atau user)

                if (imageUrl) {
                    var $state;
                    if (isProduct) {
                        // Jika produk, gunakan gambar kotak
                        $state = $('<span><img src="' + imageUrl +
                            '" class="rounded product-image me-2" width="30px" /> ' +
                            state.text + '</span>');
                    } else {
                        // Jika user, gunakan gambar bulat
                        $state = $('<span><img src="' + imageUrl +
                            '" class="rounded-circle me-2" width="30px" /> ' + state.text + '</span>');
                    }
                } else {
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

            function formatSelection(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID (placeholder), tampilkan teks saja
                }

                var imageUrl = $(state.element).data('image');
                var isProduct = $(state.element).data('type') ===
                    'product'; // Atur berdasarkan tipe (produk atau user)

                var $state;
                if (imageUrl) {
                    if (isProduct) {
                        $state = $('<span><img src="' + imageUrl + '" class="rounded me-2" width="30px" />' +
                            state.text + '</span>');
                    } else {
                        $state = $('<span><img src="' + imageUrl + '" class="rounded-circle me-2" width="30px" />' +
                            state.text + '</span>');
                    }
                } else {
                    $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }
        });
    </script>
@endpush
