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

    <div class="container custom-container rounded shadow-sm">
        <div class="mb-4 d-flex align-items-center">
            <input type="text" id="searchAddress" class="form-control flex-grow-1" placeholder="Cari Alamat"
                onkeyup="filterAddress()" />
            <a class="delete-icon rounded-lg ms-2 p-2 d-flex align-items-center justify-content-center fs-3"
                style="width: 44px; height: 44px">
                +
            </a>
        </div>

        <form action="#">
            <div class="address-card p-3 mb-3 border rounded-lg position-relative selected">
                <!-- Icon Check (di lapisan paling atas) -->
                <i class="bi bi-check-circle-fill text-primary check-icon-top fs-1"></i>

                <!-- Section Data -->
                <div onclick="selectAddress(this)" data-address="Rumah Emina Cantik">
                    <h6 class="fw-bold">Rumah</h6>
                    <h5 class="fw-bold">Emina Cantik</h5>
                    <p class="mb-1">08211786537</p>
                    <p class="text-muted small">
                        Alamat lengkap, Desa, Kecamatan, Kota, Prov, Kode Pos
                    </p>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt text-primary me-2"></i>
                        <span class="text-primary">Sudah Pinpoint</span>
                    </div>
                </div>

                <!-- Section Button -->
                <div class="d-flex align-items-center mt-2" style="height: 36px">
                    <a href="{{ route('user.addresses.edit') }}"
                        class="btn btn-outline-primary btn-sm flex-grow-1 d-flex justify-content-center align-content-center">
                        Ubah Alamat
                    </a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#deleteAddressModal"
                        class="delete-icon ms-2 h-100 p-2">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>
            </div>
            <div class="address-card p-3 mb-3 border rounded-lg position-relative">
                <!-- Icon Check (di lapisan paling atas) -->
                <i class="bi bi-check-circle-fill text-primary check-icon-top fs-1"></i>

                <!-- Section Data -->
                <div onclick="selectAddress(this)" data-address="Rumah Emina Cantik">
                    <h6 class="fw-bold">Rumah</h6>
                    <h5 class="fw-bold">Emina Cantik</h5>
                    <p class="mb-1">08211786537</p>
                    <p class="text-muted small">
                        Alamat lengkap, Desa, Kecamatan, Kota, Prov, Kode Pos
                    </p>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt text-primary me-2"></i>
                        <span class="text-primary">Sudah Pinpoint</span>
                    </div>
                </div>

                <!-- Section Button -->
                <div class="d-flex align-items-center mt-2" style="height: 36px">
                    <a href="{{ route('user.addresses.edit') }}"
                        class="btn btn-outline-primary btn-sm flex-grow-1 d-flex justify-content-center align-content-center">
                        Ubah Alamat
                    </a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#deleteAddressModal"
                        class="delete-icon ms-2 h-100 p-2">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>
            </div>



            <div class="text-center">
                <button class="btn btn-primary w-100 mt-3">Pilih Alamat</button>
            </div>
        </form>
    </div>

    <x-user-modal-bottom title="Hapus Alamat" id="deleteAddressModal">
        <p>Apakah Anda yakin ingin menghapus alamat ini?</p>
        <hr />
        <div class="d-flex justify-content-end gap-1 mt-3">
            <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-danger" data-bs-dismiss="modal">Hapus</button>
        </div>
    </x-user-modal-bottom>

@endsection

@push('scripts')
    <script>
        function filterAddress() {
            let input = document.getElementById("searchAddress");
            let filter = input.value.toLowerCase();
            let addressCards = document.getElementsByClassName("address-card");

            for (let i = 0; i < addressCards.length; i++) {
                let address = addressCards[i].getAttribute("data-address").toLowerCase();
                if (address.includes(filter)) {
                    addressCards[i].style.display = "";
                } else {
                    addressCards[i].style.display = "none";
                }
            }
        }

        function selectAddress(card) {
            // Mendapatkan parent dari elemen yang diklik
            let addressCard = card.closest('.address-card');

            // Menghapus kelas 'selected' dari semua kartu
            let addressCards = document.getElementsByClassName("address-card");
            for (let i = 0; i < addressCards.length; i++) {
                addressCards[i].classList.remove("selected");
            }

            // Menambahkan kelas 'selected' ke kartu yang dipilih
            addressCard.classList.add("selected");
        }
    </script>
@endpush
