@extends('user.layouts.sub-app') @section('title', 'Alamat') @push('styles')
<style>
    .bg-light-green {
        background-color: #e6f7e6;
    }

    .address-card {
        transition: all 0.3s ease;
        padding: 1.5rem;
        border: 1px solid #e4e7ed;
        border-radius: 10px;
        cursor: pointer;
        background-color: #ffffff;
        position: relative;
    }

    .address-card.selected {
        background-color: #e6f7ff;
        /* Ubah latar belakang saat dipilih */
        border-color: #007bff;
    }

    .address-card:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* #searchAddress {
    border-radius: 20px;
    padding: 0.75rem 1rem;
    border: 1px solid #dfe3e8;
} */

    .custom-mobile-container {
        max-width: 600px;
        margin: 0 auto;
    }

    .fw-bold {
        color: #333;
    }

    /* Style for check icon */
    .check-icon {
        display: none;
    }

    /* Show check icon only for selected card */
    .address-card.selected .check-icon {
        display: inline-block;
    }

    /* Show delete button only for unselected cards */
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
@endpush @section('content')

<!-- Header Area-->
<!-- resources/views/components/user-header-back-title.blade.php -->
<div class="header-area container" id="headerArea">
    <div class="container">
        <!-- Header Content-->
        <div class="header-content position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button p-2">
                <a onclick="goBack()" href="#" class="text-dark fw-bold">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </div>
            <!-- Page Title-->
            <div class="page-heading p-2 ">
                <span class="fs-6 fw-bold">Daftar Alamat</span>
            </div>

            <div class="back-button p-2">
                <a href="#" class="text-dark">
                    <i class="bi bi-chevron-left" hidden></i>
                </a>
            </div>
        </div>
    </div>
</div>


<div class="container custom-container rounded shadow-sm">
    <!-- Search Box -->
    <div class="mb-4 d-flex align-items-center">
        <input type="text" id="searchAddress" class="form-control flex-grow-1" placeholder="Cari Alamat"
            onkeyup="filterAddress()" />
        <a class="delete-icon rounded-lg ms-2 p-2 d-flex align-items-center justify-content-center fs-3"
            style="width: 44px; height: 44px">
            +
        </a>
    </div>

    <!-- Address Card 1 -->
    <div class="address-card p-3 mb-3 border rounded-lg" data-address="Rumah Emina Cantik"
        onclick="selectAddress(this)">
        <h6 class="fw-bold">Rumah</h6>
        <h5 class="fw-bold">Emina Cantik</h5>
        <p class="mb-1">08211786537</p>
        <p class="text-muted small">
            Alamat lengkap, Desa, Kecamatan, Kota, Prov, Kode Pos
        </p>
        <div class="d-flex align-items-center">
            <i class="bi bi-geo-alt text-primary me-2"></i>
            <span class="text-primary">Sudah Pinpoint</span>
            <i class="bi bi-check-circle-fill text-primary ms-auto check-icon"></i>
        </div>
        <div class="d-flex align-items-center mt-2" style="height: 36px">
            <a href="{{ route('user.addresses.edit') }}"
                class="btn btn-outline-primary btn-sm flex-grow-1 d-flex justify-content-center align-content-center">
                Ubah Alamat
            </a>
            <a href="#" class="delete-icon ms-2 h-100 p-2">
                <i class="bi bi-trash"></i>
            </a>
        </div>
    </div>

    <!-- Address Card 1 -->
    <div class="address-card p-3 mb-3 rounded-lg border" data-address="Kamar Emina Cantik"
        onclick="selectAddress(this)">
        <h6 class="fw-bold">Kamar</h6>
        <h5 class="fw-bold">Emina Cantik</h5>
        <p class="mb-1">08211786537</p>
        <p class="text-muted small">
            Alamat lengkap, Desa, Kecamatan, Kota, Prov, Kode Pos
        </p>
        <div class="d-flex align-items-center">
            <i class="bi bi-geo-alt text-primary me-2"></i>
            <span class="text-primary">Sudah Pinpoint</span>
            <i class="bi bi-check-circle-fill text-primary ms-auto check-icon"></i>
        </div>
        <div class="d-flex align-items-center mt-2" style="height: 36px">
            <button class="btn btn-outline-primary btn-sm flex-grow-1 h-100">
                Ubah Alamat
            </button>
            <a href="#" class="delete-icon ms-2 h-100 p-2">
                <i class="bi bi-trash"></i>
            </a>
        </div>
    </div>

    <!-- Choose Address Button -->
    <div class="text-center">
        <button class="btn btn-primary w-100 mt-3">Pilih Alamat</button>
    </div>
</div>

@endsection @push('scripts')
<!-- JavaScript -->
<script>
    function filterAddress() {
        let input = document.getElementById("searchAddress");
        let filter = input.value.toLowerCase();
        let addressCards = document.getElementsByClassName("address-card");

        for (let i = 0; i < addressCards.length; i++) {
            let address = addressCards[i]
                .getAttribute("data-address")
                .toLowerCase();
            if (address.includes(filter)) {
                addressCards[i].style.display = "";
            } else {
                addressCards[i].style.display = "none";
            }
        }
    }

    function selectAddress(card) {
        // Remove selected class and hide check icon from all cards
        let addressCards = document.getElementsByClassName("address-card");
        for (let i = 0; i < addressCards.length; i++) {
            addressCards[i].classList.remove("selected");
        }

        // Add selected class and show check icon to the clicked card
        card.classList.add("selected");
    }

    function goBack() {
        let history = JSON.parse(localStorage.getItem('navigation_history')) || [];

        if (history.length > 1) {
            history.pop(); // Hapus halaman saat ini
            let previousUrl = history.pop(); // Ambil halaman sebelumnya
            localStorage.setItem('navigation_history', JSON.stringify(history));
            window.location.href = previousUrl;
        } else {
            window.location.href = "{{ route('user.dashboard') }}";
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        let history = JSON.parse(localStorage.getItem('navigation_history')) || [];
        let currentUrl = window.location.href;

        // Cek apakah URL saat ini sudah ada di bagian paling akhir history
        if (!history.length || history[history.length - 1] !== currentUrl) {
            history.push(currentUrl); // Tambahkan URL saat ini
            localStorage.setItem('navigation_history', JSON.stringify(history));
        }
    });
</script>
@endpush
