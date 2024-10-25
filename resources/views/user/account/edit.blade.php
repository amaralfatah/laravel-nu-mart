@extends('user.layouts.sub-app')
@section('title', 'Dashboard')

@push('styles')
    <style>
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

        .select2-container--default .select2-selection--single {
            height: 38px;
            border-radius: 0.25rem;
            border-color: #ced4da;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <x-user-header-back-title title="Profil Saya" href="{{ route('user.accounts') }}" />

    <div class="container custom-container p-3 d-flex flex-column">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.accounts.update') }}" method="POST" id="profileForm" enctype="multipart/form-data"
            class="mt-4 d-flex flex-column flex-grow-1">
            @method('PUT')
            @csrf

            <div class="d-flex justify-content-center align-items-center flex-column mb-3">
                <div class="profile-picture">
                    <img id="profileImage"
                        src="{{ $user->profile_picture ? asset('storage/profile_pictures/' . $user->profile_picture) : asset('sneat/assets/img/avatars/default.jpg') }}"
                        alt="Profile Picture">
                </div>
                <div class="change-photo-text">
                    <input type="file" id="photoInput" name="profile_picture" accept="image/*" style="display:none;">
                    <a href="#" class="text-primary fw-bold" id="changePhotoBtn">Ubah Foto Profil</a>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="name">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="username">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                    name="username" value="{{ old('username', $user->username) }}" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="email">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-dark fw-bold" for="phone">No. Telpon</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                    name="phone" value="{{ old('phone', $user->phone) }}" required>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-auto">
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            </div>
        </form>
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
                // Validate file size (2MB max)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    this.value = '';
                    return;
                }

                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Tipe file tidak valid. Gunakan JPG, PNG, atau GIF.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Form validation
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
