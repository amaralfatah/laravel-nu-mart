@extends('layouts.app')
@section('title', 'Daftar Artikel - Nu Mart')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Daftar Artikel</h3>
            <a href="{{ route('admingudang.pengaturan.konten.tambah') }}"
                class="btn btn-primary-custom d-flex btn-sm justify-content-center align-items-center fw-bold">
                <i data-feather="plus" class="me-2"></i>
                Tambah Artikel
            </a>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <div>
                    @if (session('success'))
                        @component('components.alert', [
                            'type' => 'success',
                            'message' => session('success'),
                        ])
                        @endcomponent
                    @endif

                    @component('components.confirmation-modal', [
                        'message' => 'Apakah yakin menghapus artikel ini?',
                        'modalId' => 'confirmationModal',
                        'title' => 'Konfirmasi Hapus Artikel',
                        'url' => route('admingudang.pengaturan.konten.delete', ['id' => 'ini data id']),
                    ])
                    @endcomponent

                </div>

                <div class="table-responsive">
                    <table class="table-striped table" id="articleTable">
                        <thead>
                            <tr>
                                <th>Judul Artikel</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($konten as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3">
                                                    <img src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('sneat/assets/img/elements/2.jpg') }}"
                                                        alt="Thumbnail" class="rounded-2">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="text-heading mb-0">
                                                    {{ Str::limit($item->judul_artikel, 50) }}
                                                </h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{!! Str::limit($item->deskripsi, 30) !!}</td>
                                    <td>
                                        <a href="{{ route('admingudang.pengaturan.konten.show', ['id' => $item->id]) }}"
                                            class="text-secondary fw-bold me-3">
                                            <i data-feather="eye" class="me-2"></i>
                                        </a>
                                        <a href="{{ route('admingudang.pengaturan.konten.edit', ['id' => $item->id]) }}"
                                            class="text-secondary fw-bold me-3">
                                            <i data-feather="edit-2" class="me-2"></i>
                                        </a>
                                        <a href="" class="text-secondary fw-bold" data-bs-toggle="modal"
                                            data-bs-target="#confirmationModal"
                                            onclick="setDeleteUrl('{{ route('admingudang.pengaturan.konten.delete', ['id' => $item->id]) }}')">
                                            <i data-feather="trash-2" class="me-2"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada artikel yang tersedia.</td>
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
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/datatables/responsive.bootstrap5.css">
@endpush

@push('scripts')
    <script src="{{ asset('sneat') }}/assets/vendor/libs/datatables/datatables-bootstrap5.js"></script>

    <script>
        $(document).ready(function() {
            $('#articleTable').DataTable();
        });

        function setDeleteUrl(url) {
            $('#confirmationModal form').attr('action', url);
        }
    </script>
@endpush
