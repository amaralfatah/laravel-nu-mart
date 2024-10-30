@extends('layouts.app')
@section('title', 'Tambah Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between mb-2">
            <h3 class="fw-bold fs-1 text-black">Tanda Tangan</h3>
            <a href="#!" class="btn btn-primary-custom btn-sm d-flex justify-content-center align-items-center fw-bold"
                data-bs-target="#modalAddSignature" data-bs-toggle="modal">
                <i data-feather="plus" class="me-2"></i>
                Tambah Tanda Tangan
            </a>
        </div>

        <!-- / alert -->
        @if (session('success'))
            @component('components.alert', [
                'type' => 'success',
                'message' => session('success'),
            ])
            @endcomponent
        @endif
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                @include('components.alert', [
                    'type' => 'danger',
                    'message' => $error,
                ])
            @endforeach
        @endif

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table-striped table" id="myTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanda Tangan</th>
                                <th>Nama</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($data as $dataItem)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="">
                                        <img src="{{ asset('storage/tanda-tangan') }}/{{ $dataItem->foto_tanda_tangan }}"
                                            alt="gambar produk" class="rounded" width="100px">
                                    </td>
                                    <td>{{ $dataItem->nama }}</td>
                                    @if (Auth::user()->role == 'admingudang')
                                        <td>
                                            <a href="#" style="color: inherit">
                                                <span data-bs-toggle="modal" data-bs-target="#modalEdit{{ $dataItem->id }}">
                                                    <i data-feather="edit-2"></i>
                                                </span>
                                            </a>
                                            <a href="#!" style="color: inherit">
                                                <span data-bs-toggle="modal" data-bs-target="#deleteSignature">
                                                    <i data-feather="trash-2"></i>
                                                </span>
                                            </a>
                                        </td>
                                    @endif
                                    {{-- modal edit --}}

                                    @include('admin-gudang.signature.partials.modal-edit-signature', [
                                        'modalId' => 'modalEdit' . $dataItem->id,
                                        'data' => $dataItem,
                                    ])
                                    @component('components.confirmation-modal', [
                                        'modalId' => 'deleteSignature',
                                        'title' => 'Konfirmasi Hapus Tanda Tangan',
                                        'message' => 'Apakah anda yakin ingin menghapus Tanda Tangan ini?',
                                        'url' => route('tanda-tangan.destroy', $dataItem->id),
                                    ])
                                    @endcomponent
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- / modal -->
    @include('admin-gudang.signature.partials.modal-add-signature')
@endsection



@push('styles')
@endpush

@push('scripts')
    <script src="{{ asset('sneat') }}/assets/js/extended-ui-perfect-scrollbar.js"></script>
@endpush
