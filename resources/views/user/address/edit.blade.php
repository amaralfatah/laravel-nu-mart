@extends('user.layouts.sub-app')
@section('title', 'Alamat')
@push('styles')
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
    </style>
@endpush

@section('content')

    <!-- Header Area-->
    <x-user-header-back-title href="{{ route('user.addresses') }}" title="Daftar Alamat" />

    <div class="container custom-container rounded shadow-sm p-4">
        <form>
            <!-- Nama Penerima -->
            <div class="mb-3">
                <label for="namaPenerima" class="form-label">Nama Penerima</label>
                <input type="text" class="form-control" id="namaPenerima" value="Emina Cantik">
            </div>

            <!-- Nomor HP -->
            <div class="mb-3">
                <label for="nomorHP" class="form-label">Nomor HP</label>
                <input type="text" class="form-control" id="nomorHP" value="6282XXXXXXX">
            </div>

            <!-- Label Alamat -->
            <div class="mb-3">
                <label for="labelAlamat" class="form-label">Label Alamat</label>
                <input type="text" class="form-control" id="labelAlamat" value="Rumah">
            </div>

            <!-- Pilihan Label Alamat -->
            <div class="address-labels mb-3">
                <button type="button" class="btn btn-sm btn-label btn-primary active">Rumah</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Apartemen</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Kantor</button>
                <button type="button" class="btn btn-sm btn-label btn-outline-secondary">Pos</button>
            </div>

            <!-- Provinsi dan Kabupaten/Kota -->
            <div class="row mb-3">
                <div class="col">
                    <label for="provinsi" class="form-label">Provinsi</label>
                    <select class="form-select" id="provinsi">
                        <option selected>Jawa Barat</option>
                    </select>
                </div>
                <div class="col">
                    <label for="kota" class="form-label">Kabupaten/Kota</label>
                    <select class="form-select" id="kota">
                        <option selected>Bandung</option>
                    </select>
                </div>
            </div>

            <!-- Kecamatan dan Desa -->
            <div class="row mb-3">
                <div class="col">
                    <label for="kecamatan" class="form-label">Kecamatan</label>
                    <select class="form-select" id="kecamatan">
                        <option selected>Cihami</option>
                    </select>
                </div>
                <div class="col">
                    <label for="desa" class="form-label">Desa</label>
                    <select class="form-select" id="desa">
                        <option selected>Teumahi</option>
                    </select>
                </div>
            </div>

            <!-- Kode POS -->
            <div class="mb-3">
                <label for="kodePOS" class="form-label">Kode POS</label>
                <input type="text" class="form-control" id="kodePOS">
            </div>

            <!-- Alamat Lengkap -->
            <div class="mb-3">
                <label for="alamatLengkap" class="form-label">Alamat Lengkap</label>
                <input type="text" class="form-control" id="alamatLengkap">
            </div>

            <!-- Pinpoint -->
            <div class="mb-3">
                <label for="pinpoint" class="form-label">Pinpoint</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="pinpoint" placeholder="Tambah Pinpoint (Opsional)">
                    <a href="{{ route('user.addresses.edit-map') }}" class="btn btn-primary" type="button">Atur</a>
                </div>
            </div>

            <!-- Button Simpan -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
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
                document.getElementById('labelAlamat').value = this.textContent.trim();
            });
        });
    </script>
@endpush
