{{-- admin-gudang/store/edit --}}

@extends('layouts.app')
@section('title', 'Jasa Pengiriman - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Jasa Pengiriman</h3>
        </div>

        <!-- / alert -->
        @if (session('success'))
            @component('components.alert', ['type' => 'success', 'message' => session('success')])
            @endcomponent
        @elseif(session('error'))
            @component('components.alert', ['type' => 'danger', 'message' => session('error')])
            @endcomponent
        @elseif($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-striped table" id="datatables">
                        <thead>
                            <tr>
                                <th>Judul Artikel</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">

                            @forelse($deliveryServices as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        <a class="text-secondary fw-bold me-3"
                                            href="{{ route('admingudang.pengaturan.konten.edit', ['id' => $item->id]) }}">
                                            <i class="me-2" data-feather="edit-2"></i>
                                        </a>
                                        <a class="text-secondary fw-bold" data-bs-toggle="modal"
                                            data-bs-target="#confirmationModal" href="#"
                                            onclick="setDeleteUrl('{{ route('admingudang.pengaturan.konten.delete', ['id' => $item->id]) }}')">
                                            <i class="me-2" data-feather="trash-2"></i>
                                        </a>

                                        <a class="btn btn-sm btn-warning"
                                            href="{{ route('jasa-pengiriman.update', $item->id) }}">Update</a>

                                        <form class="d-inline" action="{{ route('jasa-pengiriman.destroy', $item->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center" colspan="3">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <link href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css" rel="stylesheet">
    <link href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatables').DataTable();
        });

        function setDeleteUrl(url) {
            $('#confirmationModal form').attr('action', url);
        }
    </script>
@endpush
