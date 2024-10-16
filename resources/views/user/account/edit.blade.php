@extends('user.layouts.sub-app')
@section('title', 'Dashboard')

@push('styles')
    <style>
        /* Styling for profile picture */
        .profile-picture img {
            border-radius: 50%;
            width: 120px;
            height: 120px;
            object-fit: cover;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .change-photo-text {
            margin-top: 10px;
        }

        .input-group-text img {
            margin-right: 5px;
        }

        /* Styling for select options with flag */
        select.flag-select {
            appearance: none;
            background-color: white;
            border: 1px solid #ced4da;
            padding: 0.375rem 2.25rem 0.375rem 0.75rem;
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 16px;
            width: 100%;
            border-radius: 0.25rem;
        }

        /* Styling tambahan untuk select2 */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border-radius: 0.25rem;
            border-color: #ced4da;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')

    <x-user-header-back-title title="Profil Saya" backUrl="{{ route('user.accounts') }}" />

    <div class="container custom-container p-3">
        <!-- Profile Picture -->
        <div class="d-flex justify-content-center align-items-center flex-column mb-3">
            <div class="profile-picture">
                <img id="profileImage" src="{{ asset('affan/img/bg-img/19.png') }}" alt="Profile Picture">
            </div>
            <div class="change-photo-text">
                <input type="file" id="photoInput" accept="image/*" style="display:none;">
                <a href="#" class="text-primary fw-bold" id="changePhotoBtn">Ubah Foto Profil</a>
            </div>
        </div>

        <!-- Form Start -->
        <form action="#" method="POST" id="profileForm" class="mt-4">
            @csrf

            <!-- First Name and Last Name -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-dark fw-bold" for="first_name">Nama Awal</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Nama Awal"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label text-dark fw-bold" for="last_name">Nama Akhir</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Nama Akhir"
                        required>
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    placeholder="cody.fisher45@example.com" required>
            </div>

            <!-- Date of Birth -->
            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="dob">Tanggal Lahir</label>
                <input type="date" class="form-control" id="dob" name="dob" value="1990-07-12" required>
            </div>

            <!-- Gender -->
            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="gender">Jenis Kelamin</label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <!-- Country and Phone Number -->
            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="country">Negara</label>
                <select class="form-select flag-select" id="country" name="country">
                    <option></option>
                    @foreach ($countries as $country)
                        @php
                            $iddRoot = isset($country['idd']['root']) ? $country['idd']['root'] : '';
                            $iddSuffix = isset($country['idd']['suffixes'][0]) ? $country['idd']['suffixes'][0] : '';
                            $countryCode = $iddRoot . $iddSuffix;
                        @endphp
                        <option value="{{ $country['cca2'] }}" data-flag="{{ $country['flags']['png'] }}"
                            data-code="{{ $countryCode }}">
                            {{ $country['name']['common'] }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="phone">No. Handphone</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <img id="countryFlag"
                            src="https://upload.wikimedia.org/wikipedia/en/a/a4/Flag_of_the_United_States.svg"
                            alt="Country Flag" width="20">
                    </span>
                    <input type="tel" class="form-control" id="phone" name="phone"
                        placeholder="+1 234 453 231 506" required>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mb-3">
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            </div>
        </form>
        <!-- Form End -->

    </div>

@endsection

@push('scripts')
    <script>
        document.getElementById('changePhotoBtn').addEventListener('click', function() {
            document.getElementById('photoInput').click();
        });

        document.getElementById('photoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Change phone number placeholder and flag based on selected country
        function updatePhoneAndFlag() {
            const selectedOption = $('#country').find(':selected');
            const countryCode = selectedOption.data('code');
            const countryFlag = selectedOption.data('flag');

            if (countryCode && countryFlag) {
                document.getElementById('phone').placeholder = countryCode + " 123 456 789";
                document.getElementById('countryFlag').src = countryFlag;
            }
        }

        // Select2 initialization and event handler
        $(document).ready(function() {
            $('#country').select2({
                placeholder: 'Pilih negara',
                allowClear: true
            });

            // Trigger the update when the selection changes
            $('#country').on('change', function() {
                updatePhoneAndFlag();
            });

            // Initial load if there's a pre-selected country
            updatePhoneAndFlag();
        });

        // Simple form validation
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;

            if (!validateEmail(email)) {
                e.preventDefault();
                alert('Email tidak valid!');
            } else if (!validatePhone(phone)) {
                e.preventDefault();
                alert('Nomor handphone tidak valid!');
            }
        });

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validatePhone(phone) {
            const re = /^\+?\d{1,3}?\d{1,14}$/;
            return re.test(phone);
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
