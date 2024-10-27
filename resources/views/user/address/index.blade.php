@extends('user.layouts.sub-app')
@section('title', 'Alamat')
@push('styles')
    <style>
        .bg-light-green {
            background-color: #e6f7e6;
        }

        .address-card {
            position: relative;
            /* Agar icon absolute berada relatif pada card ini */
        }

        .check-icon-top {
            display: none;
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.5rem;
            z-index: 10;
            /* Pastikan berada di lapisan paling atas */
        }

        .address-card.selected .check-icon-top {
            display: inline-block;
        }


        .address-card.selected {
            background-color: #e6f7ff;
            border-color: #007bff;
        }

        .address-card:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .check-icon {
            display: none;
        }

        .address-card.selected .check-icon {
            display: inline-block;
        }

        .delete-icon {
            display: inline-block;
            background-color: #e6f7e6;
            color: #28a745;
            border: none;
            border-radius: 5px;
        }

        .address-card.selected .delete-icon {
            display: none;
        }
    </style>
@endpush

@section('content')

    <x-user-header-back-title title="Alamat" href="{{ route($lastRoute) }}" />

    <!-- Container -->
    <div class="container custom-container rounded shadow-sm">
        <div class="mb-4 d-flex align-items-center">
            <input type="text" id="searchAddress" class="form-control flex-grow-1" placeholder="Cari Alamat"
                onkeyup="filterAddress()" />
            <a href="{{ route('user.addresses.add') }}"
                class="delete-icon rounded-lg ms-2 p-2 d-flex align-items-center justify-content-center fs-3"
                style="width: 44px; height: 44px">
                +
            </a>
        </div>

        @if (session('success'))
            @component('components.alert', [
                'type' => 'success',
                'message' => session('success'),
            ])
            @endcomponent
        @endif
        @foreach ($alamat_user as $dataItem)
            <div onclick="fetchPutAddress({{ json_encode($dataItem->id) }})"
                class="address-card p-3 mb-3 border rounded-lg position-relative {{ $dataItem->is_active ? 'selected' : '' }}"
                style="cursor: pointer;">
                <i class="bi bi-check-circle-fill text-primary check-icon-top fs-1"></i>

                <!-- Section Data -->
                <h6 class="fw-bold">{{ $dataItem->label_alamat }}</h6>
                <h5 class="fw-bold">{{ $dataItem->nama }}</h5>
                <p class="mb-1">{{ $dataItem->hp }}</p>
                <p class="text-muted small">
                    {{ $dataItem->alamat }}, {{ $dataItem->kecamatan }}, {{ $dataItem->kabupaten }},
                    {{ $dataItem->provinsi }}
                </p>
                <div class="d-flex align-items-center">
                    <i class="bi bi-geo-alt text-primary me-2"></i>
                    <span class="text-primary">Sudah Pinpoint</span>
                </div>

                <!-- Section Button -->
                <div class="d-flex align-items-center mt-2" style="height: 36px">
                    <a href="{{ route('user.addresses.edit') }}"
                        class="btn btn-outline-primary btn-sm flex-grow-1 d-flex justify-content-center align-content-center">
                        Ubah Alamat
                    </a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#deleteAddressModal{{ $dataItem->id }}"
                        class="delete-icon ms-2 h-100 p-2">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>

                <!-- Icon Check (di lapisan paling atas) -->
            </div>

            <x-user-modal-bottom title="Hapus Alamat" id="deleteAddressModal{{ $dataItem->id }}">
                <p>Apakah Anda yakin ingin menghapus alamat ini?</p>
                <hr />
                <div class="d-flex justify-content-end gap-1 mt-3">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('user.addresses.delete', $dataItem->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </x-user-modal-bottom>
        @endforeach
    </div>

@endsection

@push('scripts')
    <script>
        function filterAddress() {
            var input, filter, cards, card, i, txtValue;
            input = document.getElementById("searchAddress");
            filter = input.value.toUpperCase();
            cards = document.getElementsByClassName("address-card");
            for (i = 0; i < cards.length; i++) {
                card = cards[i];
                txtValue = card.querySelector("h6").textContent || card.querySelector("h5").textContent;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            }
        }

        function fetchPutAddress(id) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(`{{ url('account/settings/addresses/fetch/`+id+`') }}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                }).then(response => response.json())
                .then(data => {
                    location.reload();
                })
        }
    </script>
@endpush
