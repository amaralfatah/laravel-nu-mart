@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Perubahan Stok</h3>
        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">
                <div>
                    <!-- alert -->
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            @include('components.alert', [
                                'type' => 'danger',
                                'message' => $error,
                            ])
                        @endforeach
                    @endif

                    @if (session('success'))
                        @component('components.alert', [
                            'type' => 'success',
                            'message' => session('success'),
                        ])
                        @endcomponent
                    @endif
                </div>
                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Varian</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Kuantitas</th>
                                <th>Tanggal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($historyPerubahan as $item)
                                <!-- product -->
                                <tr>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3"><img
                                                        src="{{ asset('sneat') }}/assets/img/elements/1.jpg"
                                                        alt="product-Wooden Chair" class="rounded-2"></div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">{{ $item->produk->nama }}</h6>
                                            </div>
                                        </div>

                                    </td>
                                    <th>{{ $item->variasi->nama }} - {{ $item->subVariasi->nama }}</th>
                                    <td>{{ $item->alasan }}</td>
                                    <td><span
                                            class="badge {{ $item->status === 'Dikembalikan' ? ' bg-label-order-finish-custom' : ' bg-label-order-sent-custom' }}">{{ $item->status }}</span>
                                    </td>
                                    <td>{{ $item->kuantitas }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td>
                                        <span class="cursor-pointer" class="text-secondary" data-bs-toggle="modal"
                                            data-id="{{ $item->id }}"
                                            data-bs-target="#modalFormLaporanStok{{ $item->id }}"><span><i
                                                    data-feather="edit-2"></i></span></span>
                                    </td>
                                </tr>
                                @include('admin-gudang.stock-report.partials.modal-add-form-control')
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">


    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">
@endpush

@push('scripts')
    <!-- / select2 -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>
    <script>
        $(document).ready(function() {

            $(document).on('click', '[data-bs-toggle="modal"]', function() {
                // Ambil ID dari data-id
                var id = $(this).data('id');
                console.log(id);

                $(".js-example-templating").select2({
                    templateResult: formatState,
                    dropdownParent: $('#modalFormLaporanStok' + id),
                    theme: 'bootstrap-5'
                });
            })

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
                        '<span><img src="' + imageUrl +
                        '" class="rounded-circle" width="30px" /> ' +
                        state.text + '</span>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }
        });
    </script>

    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable();
        });
    </script>
@endpush
