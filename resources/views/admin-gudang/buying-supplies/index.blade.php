@extends('layouts.app')
@section('title', 'Pembelian - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Histori Pembelian</h3>

            <a href="{{ route('buying-supplies.create') }}"
                class="btn btn-primary-custom d-flex justify-content-center align-items-center fw-bold">
                <i data-feather="plus" class="me-2"></i>
                Tambah Order Pembelian
            </a>
        </div>

        <!-- / table product -->
        <div class="card mt-4">

            <div class="card-body">

                <!-- alert -->
                <div>
                    @component('components.alert', ['type' => 'success', 'message' => 'Mainnya hebat!'])
                    @endcomponent
                </div>

                <!-- filter -->
                <form class="dt_adv_search">
                    <div class="d-flex gap-2">
                        <div class="col-md-3">
                            <select id="purchase-status-filter" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="proses">proses</option>
                                <option value="selesai">selesai</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="supplier-filter" class="form-select">
                                <option value="">Semua Pemasok</option>
                                <option value="Reza Arab">Reza Arab</option>
                                <option value="Ayu Tinting">Ayu Tinting</option>
                                <option value="Dedy Corbuzer">Dedy Corbuzer</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="dates" class="form-control" placeholder="Pilih Rentang Tanggal"
                                readonly>
                        </div>
                    </div>
                </form>
                <!-- filter -->

                <!-- / table supplies -->
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pemasok</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <tr>
                                <td>#2432452534</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Reza Arab</span>
                                </td>
                                <td>Rp. 1.000.000</td>
                                <td>03-10-2024</td>
                                <td><span class="badge bg-label-info">Proses</span></td>
                                <td>
                                    <a href="{{ route('buying-supplies.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('buying-supplies.edit', 1) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                            data-feather="trash-2"></i></span>
                                </td>
                            </tr>
                            <tr>
                                <td>#24324273736</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Ayu Tinting</span>
                                </td>
                                <td>Rp. 2.500.000</td>
                                <td>28-09-2024</td>
                                <td><span class="badge bg-label-success">Selesai</span></td>
                                <td>
                                    <a href="{{ route('buying-supplies.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('buying-supplies.edit', 2) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                            data-feather="trash-2"></i></span>
                                </td>
                            </tr>
                            <tr>
                                <td>#24324273736</td>
                                <td>
                                    <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar produk"
                                        class="rounded-circle" width="35px">
                                    <span>Dedy Corbuzer</span>
                                </td>
                                <td>Rp. 4.500.000</td>
                                <td>30-09-2024</td>
                                <td><span class="badge bg-label-success">Selesai</span></td>
                                <td>
                                    <a href="{{ route('buying-supplies.show', 2) }}" class="text-secondary"><span><i
                                                data-feather="eye"></i></span></a>
                                    <a href="{{ route('buying-supplies.edit', 2) }}" class="text-secondary"><span><i
                                                data-feather="edit-2"></i></span></a>
                                    <span data-bs-toggle="modal" data-bs-target="#basicModal" class="text-secondary"><i
                                            data-feather="trash-2"></i></span>
                                </td>
                            </tr>
                            {{-- modal --}}
                            @include('admin-gudang.buying-supplies.partials.modal-confirmation')
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
@endsection

@push('styles')
    <!-- data table -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.css" />
@endpush

@push('scripts')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <!-- Script DataTable dan Filter -->
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#myTable').DataTable();

            // Inisialisasi Daterangepicker
            $('input[name="dates"]').daterangepicker({
                opens: 'left',
                locale: {
                    format: 'DD-MM-YYYY',
                    cancelLabel: 'Clear' // Label untuk tombol Clear
                }
            }, function(start, end) {
                // Diperlukan saat pengguna memilih rentang tanggal
                table.draw(); // Refresh DataTable
            });

            // Filter custom untuk DataTable
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                // Ambil tanggal dari kolom ke-4 (indeks 3)
                var date = data[3];
                var dateParts = date.split('-');
                var formattedDate = moment(date, 'DD-MM-YYYY'); // Format tanggal menjadi objek moment

                // Dapatkan rentang tanggal dari Daterangepicker
                var startDate = $('input[name="dates"]').data('daterangepicker').startDate;
                var endDate = $('input[name="dates"]').data('daterangepicker').endDate;

                // Jika ada rentang tanggal yang dipilih
                if (startDate && endDate) {
                    // Return true jika tanggal berada di dalam rentang
                    return formattedDate.isBetween(startDate, endDate, undefined, '[]');
                }
                return true; // Tampilkan semua jika tidak ada filter tanggal
            });

            // Listener untuk memperbarui DataTable saat tanggal dipilih
            $('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
                table.draw();
            });
        });
    </script>
@endpush
