@extends('layouts.app')
@section('title', 'Daftar Pengguna - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Daftar Pengguna</h3>

            <a href="{{ route('users.create') }}"
                class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold">
                <i data-feather="plus" class="me-2"></i>
                Tambah Pengguna
            </a>
        </div>

        <!-- / table product -->
        <div class="card mt-4">
            <div class="card-body">

                <div>
                    <!-- alert -->
                    @component('components.alert', ['type' => 'success', 'message' => 'Mainnya hebat!'])
                    @endcomponent

                    <!-- delete alert -->
                    @component('components.confirmation-modal', [
                        'modalId' => 'deleteUserModal',
                        'title' => 'Konfirmasi Hapus Pengguna',
                        'message' => 'Apakah Anda yakin ingin menghapus Pengguna ini?',
                    ])
                    @endcomponent

                </div>

                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-3">
                            <select id="role-filter" class="form-select js-example-templating">
                                <option value="">Semua Peran</option>
                                <option value="Admin Gudang">Admin Gudang</option>
                                <option value="Keuangan">Keuangan</option>
                                <option value="Kasir">Kasir</option>
                                <option value="Pemasok">Pemasok</option>
                                <option value="Investor">Investor</option>
                                <option value="Manajer">Manajer</option>
                                <option value="Customer">Customer</option>
                            </select>
                        </div>
                    </div>
                </form>
                <!-- filter -->

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Peran</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Reza Arab</span>
                                </td>
                                <td>Admin Gudang</td>
                                <td><span class="badge bg-label-order-finish-custom">Aktif</span></td>
                                <td>
                                    <a href="{{ route('users.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('users.edit', 1) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <a href="#!" data-bs-toggle="modal" data-bs-target="#deleteUserModal"
                                        class="text-secondary"><i data-feather="trash-2"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ronaldo</span>
                                </td>
                                <td>Kasir</td>
                                <td><span class="badge bg-label-order-finish-custom">Aktif</span></td>
                                <td>
                                    <a href="{{ route('users.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('users.edit', 1) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <a href="#!" data-bs-toggle="modal" data-bs-target="#deleteUserModal"
                                        class="text-secondary"><i data-feather="trash-2"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Layla</span>
                                </td>
                                <td>Kasir</td>
                                <td><span class="badge bg-label-order-finish-custom">Aktif</span></td>
                                <td>
                                    <a href="{{ route('users.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('users.edit', 1) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <a href="#!" data-bs-toggle="modal" data-bs-target="#deleteUserModal"
                                        class="text-secondary"><i data-feather="trash-2"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Messi</span>
                                </td>
                                <td>Keuangan</td>
                                <td><span class="badge bg-label-danger">Tidak Aktif</span></td>
                                <td>
                                    <a href="{{ route('users.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('users.edit', 1) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <a href="#!" data-bs-toggle="modal" data-bs-target="#deleteUserModal"
                                        class="text-secondary"><i data-feather="trash-2"></i></a>
                                </td>
                            </tr>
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
    <!-- Script DataTable dan Filter -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable();

            // Event listener untuk filter berdasarkan koleksi
            $('#role-filter').on('change', function() {
                var role = $(this).val();

                // Filter berdasarkan kolom ke-2 (index ke-1) yang merupakan kolom "Nama Pemasok"
                if (role) {
                    table.column(1).search(role).draw();
                } else {
                    table.column(1).search('').draw(); // Tampilkan semua jika tidak ada pilihan
                }
            });

        });
    </script>


    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.js"></script>
    <!-- / select2 -->
    <script>
        $(document).ready(function() {

            $(".js-example-templating").select2({
                templateResult: formatState,
                templateSelection: formatSelection,
                theme: 'bootstrap-5'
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
                        '<span><img src="' + imageUrl + '" class="rounded-circle" width="30px" /> ' +
                        state.text + '</span>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

            // Fungsi untuk menampilkan gambar di opsi yang dipilih
            function formatSelection(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID (placeholder), tampilkan teks saja
                }

                var imageUrl = $(state.element).data('image'); // Ambil URL gambar dari data-image
                if (imageUrl) {
                    var $state = $(
                        '<span><img src="' + imageUrl +
                        '" class="rounded-circle me-2" width="30px" />' +
                        state.text + '</span>'
                    );
                } else {
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

        });
    </script>
@endpush
