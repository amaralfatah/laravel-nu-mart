@extends('user.layouts.sub-app')
@section('title', 'Alamat')
@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <style>
        .container.custom-container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #555555;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #d9d9d9;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .btn-primary {
            background-color: #28a745;
            border: none;
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #218838;
        }

        .btn-label {
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
            font-size: 12px;
            margin-right: 0.5rem;
            transition: background-color 0.3s ease;
        }

        .btn-label.active {
            background-color: #28a745;
            color: white;
        }

        .btn-label:not(.active):hover {
            background-color: #e9ecef;
        }

        .input-group .btn {
            border-radius: 8px;
        }

        .address-labels {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .d-grid .btn {
            padding: 10px 15px;
            font-size: 16px;
        }

        /* Responsive styling */
        @media (max-width: 768px) {
            .form-label {
                font-size: 12px;
            }

            .form-control {
                font-size: 12px;
            }

            .btn-primary {
                padding: 10px;
                font-size: 14px;
            }
        }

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
    <x-user-header-back-title href="{{ route('user.addresses') }}" title="Daftar Alamat" />

    <form action="{{ route('user.addresses.store') }}" method="POST">
        @csrf
        <div class="container custom-container rounded shadow-sm p-4">
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    @component('components.alert', [
                        'message' => $error,
                        'type' => 'danger',
                    ])
                        ;
                    @endcomponent
                @endforeach
            @endif
            <!-- Nama Penerima -->
            <div class="mb-3">
                <label for="namaPenerima" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama" id="namaPenerima" placeholder="Masukkan Nama"
                    required>
            </div>

            <!-- Nomor HP -->
            <div class="mb-3">
                <label for="nomorHP" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="hp" placeholder="082XXXXXXX">
            </div>

            <!-- Label Alamat -->
            <div class="mb-3">
                <label for="labelAlamat" class="form-label">Label Alamat <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="label_alamat" id="labelAlamat" value="Rumah" required>
            </div>

            <!-- Pilihan Label Alamat -->
            <div class="address-labels mb-3">
                <button type="button" class="btn btn-sm btn-label btn-primary active">Rumah</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Apartemen</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Kantor</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Pos</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Lainnya</button>
            </div>

            <!-- Provinsi dan Kabupaten/Kota -->
            <div class="mb-3">
                <label for="labelAlamat" class="form-label">Provinsi <span class="text-danger">*</span></label>
                <select class="form-select js-example-templating" id="province" required>
                    <option selected disabled>Pilih Provinsi</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province['id'] }}">
                            {{ $province['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <!-- / kabupaten -->
            <div class="mb-3">
                <label class="form-label" for="regency">Kabupaten <span class="text-danger">*</span></label>
                <select class="form-select js-example-templating" id="regency" disabled>
                    <option selected disabled>Pilih Kabupaten</option>
                </select>
            </div>

            <!-- / kecamatan -->
            <div class="mb-3">
                <label class="form-label" for="district">Kecamatan <span class="text-danger">*</span></label>
                <select class="form-select js-example-templating" id="district" disabled>
                    <option selected disabled>Pilih Kecamatan</option>
                </select>
            </div>

            <!-- / kelurahan -->
            <div class="mb-3">
                <label class="form-label" for="village">Kelurahan <span class="text-danger">*</span></label>
                <select class="form-select js-example-templating" id="village" disabled>
                    <option selected disabled>Pilih Kelurahan</option>
                </select>
            </div>

            <input type="hidden" name="provinsi" id="selected_province">
            <input type="hidden" name="kabupaten" id="selected_regency">
            <input type="hidden" name="kecamatan" id="selected_district">
            <input type="hidden" name="kelurahan" id="selected_village">
            <input type="hidden" name="lat" id="lat">
            <input type="hidden" name="long" id="long">

            <!-- / kode pos -->
            <div class="mb-3">
                <label class="form-label" for="postal_code">Kode Pos <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="postal_code" name="kode_pos" value="{{ old('kode_pos') }}"
                    required placeholder="Kode Pos">
            </div>

            <!-- Alamat Lengkap -->
            <div class="mb-3">
                <label for="alamatLengkap" class="form-label">Alamat Lengkap</label>
                <textarea class="form-control" name="alamat" rows="3" required></textarea>
            </div>
            <!-- Pinpoint -->
            <div class="mb-3">
                <label for="pinpoint" class="form-label">Pinpoint</label>
                <div id="map" class="map-container mb-4"></div>
                <button type="button"
                    class="btn btn-location btn-outline-success d-flex align-items-center justify-content-center mb-3">
                    <i class="bi bi-geo-alt-fill me-2"></i> Gunakan Lokasi Saat Ini
                </button>
            </div>

            <!-- Button Simpan -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form>

@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <!-- JavaScript -->
    <script>
        document.querySelectorAll('.btn-label').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.btn-label').forEach(btn => {
                    btn.classList.remove('active', 'btn-primary');
                    btn.classList.add('btn-outline-secondary');
                });

                this.classList.add('active', 'btn-primary');
                this.classList.remove('btn-outline-secondary');
                const labelAlamatInput = document.getElementById('labelAlamat');

                if (this.textContent.trim() === 'Lainnya') {
                    labelAlamatInput.placeholder = 'Contoh: "Kostan"';
                    labelAlamatInput.value = '';
                    labelAlamatInput.focus();
                } else {
                    labelAlamatInput.value = this.textContent.trim();
                }

            });
        });
    </script>
    <script>
        // Mengambil data kabupaten berdasarkan provinsi yang dipilih
        document.getElementById('province').addEventListener('change', function() {
            const provinceId = this.value;
            const provinceName = this.options[this.selectedIndex].text; // Ambil nama provinsi yang dipilih
            document.getElementById('selected_province').value = provinceName;

            fetch(`{{ url('api/wilayah') }}?type=regencies&id=` + provinceId + ``)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                    } else {
                        let options = '<option selected disabled>Pilih Kabupaten</option>';
                        data.forEach(regency => {
                            options += `<option value="${regency.id}">${regency.name}</option>`;
                        });
                        document.getElementById('regency').innerHTML = options;
                        document.getElementById('regency').disabled = false;
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan saat mengambil data kabupaten.');
                });
        });

        // Mengambil data kecamatan berdasarkan kabupaten yang dipilih
        document.getElementById('regency').addEventListener('change', function() {
            const regencyId = this.value;
            const regencyName = this.options[this.selectedIndex].text; // Ambil nama kabupaten yang dipilih
            document.getElementById('selected_regency').value = regencyName;

            fetch(`{{ url('api/wilayah') }}?type=districts&id=` + regencyId + ``)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                    } else {
                        let options = '<option selected disabled>Pilih Kecamatan</option>';
                        data.forEach(district => {
                            options += `<option value="${district.id}">${district.name}</option>`;
                        });
                        document.getElementById('district').innerHTML = options;
                        document.getElementById('district').disabled = false;
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan saat mengambil data kecamatan.');
                });
        });

        // Mengambil data kelurahan berdasarkan kecamatan yang dipilih
        document.getElementById('district').addEventListener('change', function() {
            const districtId = this.value;
            const districtName = this.options[this.selectedIndex].text; // Ambil nama kecamatan yang dipilih
            document.getElementById('selected_district').value = districtName;

            fetch(`{{ url('api/wilayah') }}?type=villages&id=` + districtId + ``)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                    } else {
                        let options = '<option selected disabled>Pilih Kelurahan</option>';
                        data.forEach(village => {
                            options += `<option value="${village.id}">${village.name}</option>`;
                        });
                        document.getElementById('village').innerHTML = options;
                        document.getElementById('village').disabled = false;
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan saat mengambil data kelurahan.');
                });
        });

        // Fungsi untuk mengubah string menjadi huruf pertama kapital (title case)
        function toTitleCase(str) {
            return str.toLowerCase().split(' ').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }

        // Fungsi untuk menghapus kata "Kabupaten" atau "Kota" dari nama wilayah
        function removeKabupatenKota(str) {
            return str.replace(/^(kabupaten|kota)\s+/i, '').trim();
        }

        // Mengambil kode pos berdasarkan kelurahan yang dipilih
        document.getElementById('village').addEventListener('change', function() {
            const villageName = this.options[this.selectedIndex].text; // Get the selected village name
            document.getElementById('selected_village').value = villageName;

            const selectedProvince = toTitleCase(document.getElementById('province').options[document
                .getElementById('province').selectedIndex].text.trim());
            const selectedRegency = toTitleCase(removeKabupatenKota(document.getElementById('regency').options[
                document.getElementById('regency').selectedIndex].text.trim()));
            const selectedDistrict = toTitleCase(document.getElementById('district').options[document
                .getElementById('district').selectedIndex].text.trim());

            // Fetch postal code based on the village name
            fetch(`https://kodepos.vercel.app/search/?q=${villageName}`)
                .then(response => response.json())
                .then(data => {
                    resetPostalCodeField();
                    if (data.statusCode === 200 && data.data.length > 0) {
                        const matchedData = data.data.find(item => {
                            return item.province.trim().toLowerCase() === selectedProvince
                                .toLowerCase() &&
                                removeKabupatenKota(item.regency.trim().toLowerCase()) ===
                                selectedRegency.toLowerCase() &&
                                item.district.trim().toLowerCase() === selectedDistrict.toLowerCase();
                        });

                        if (matchedData) {
                            document.getElementById('postal_code').value = matchedData.code;
                        } else {
                            resetPostalCodeField();
                        }
                    } else {
                        resetPostalCodeField();
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan saat mengambil data kode pos.');
                });

            function resetPostalCodeField() {
                document.getElementById('postal_code').value = '';
                document.getElementById('postal_code').placeholder = 'Masukkan Kode POS';
            }
        });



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
                    document.getElementById('lat').value = '';
                    document.getElementById('long').value = '';
                    document.getElementById('lat').value = lat;
                    document.getElementById('long').value = lon;

                    map.setView([lat, lon], 15);
                    marker.setLatLng([lat, lon]).bindPopup('Lokasi Anda').openPopup();
                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        });
    </script>
@endpush
