@extends('user.layouts.sub-app')
@section('title', 'Atur Lokasi')
@push('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />

    <style>
        .custom-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.3s ease;
        }

        .custom-container:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .map-container {
            height: 300px;
            border-radius: 10px;
            overflow: hidden;
        }

        .location-info {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .location-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }

        .location-subtitle {
            font-size: 14px;
            color: #555;
        }

        .btn-location {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border-radius: 8px;
            border: 1px solid #28a745;
            color: #28a745;
            background-color: #e6f7e7;
            transition: all 0.3s ease;
        }

        .btn-location:hover {
            background-color: #c4e4bc;
            border-color: #218838;
            color: #218838;
        }

        .btn-select-location {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            border-radius: 8px;
            background-color: #28a745;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-select-location:hover {
            background-color: #218838;
        }
    </style>
@endpush

@section('content')

    <!-- Header Area-->
    <x-user-header-back-title href="{{ route('user.addresses.edit') }}" title="Daftar Alamat" />

    <div class="container custom-container rounded shadow-sm p-4">
        <!-- Map Section -->
        <div id="map" class="map-container mb-4"></div>

        <!-- Location Info -->
        <div class="location-info mb-4">
            <span class="location-title">Desa</span>
            <br>
            <span class="fw-normal">Kecamatan, Kota, Provinsi</span>
        </div>

        <!-- Use Current Location Button -->
        <button class="btn btn-location btn-outline-success d-flex align-items-center justify-content-center mb-3">
            <i class="bi bi-geo-alt-fill me-2"></i> Gunakan Lokasi Saat Ini
        </button>

        <!-- Select Location Button -->
        <button class="btn btn-primary btn-select-location">
            Pilih Lokasi
        </button>
    </div>


@endsection

@push('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

    <script>
        // Initialize Leaflet Map
        var map = L.map('map').setView([-6.200000, 106.816666], 13); // Center map on Jakarta

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
        }).addTo(map);

        // Add Marker to Map
        var marker = L.marker([-6.200000, 106.816666]).addTo(map)
            .bindPopup('Lokasi Anda Saat Ini').openPopup();

        // Placeholder for the "Use Current Location" button
        document.querySelector('.btn-location').addEventListener('click', function() {
            // Use HTML5 Geolocation API
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    map.setView([lat, lon], 15);
                    marker.setLatLng([lat, lon]).bindPopup('Lokasi Anda').openPopup();
                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        });
    </script>
@endpush
