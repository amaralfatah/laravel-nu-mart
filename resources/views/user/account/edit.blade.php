@extends('user.layouts.sub-app')
@section('title', 'Dashboard')

@push('styles')
    <style>
        .profile-picture-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto;
        }

        .profile-picture {
            position: relative;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .profile-picture img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .change-photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.6);
            padding: 8px;
            text-align: center;
            color: white;
            font-size: 0.9rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .profile-picture-container:hover .change-photo-overlay {
            opacity: 1;
        }

        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #6610f2;
            box-shadow: 0 0 0 0.2rem rgba(102, 16, 242, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: #344767;
            margin-bottom: 0.5rem;
        }

        .floating-feedback {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: none;
        }

        .form-control.is-valid~.floating-feedback.valid,
        .form-control.is-invalid~.floating-feedback.invalid {
            display: block;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .loading-indicator {
            display: none;
            margin-left: 8px;
        }

        .form-submitting .loading-indicator {
            display: inline-block;
        }
    </style>
@endpush

@section('content')
    <x-user-header-back-title title="Profil Saya" href="{{ route('user.accounts') }}" />

    <div class="container custom-container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('user.accounts.update') }}" method="POST" id="profileForm" enctype="multipart/form-data"
            class="needs-validation" novalidate>
            @method('PUT')
            @csrf

            <div class="profile-picture-container mb-4">
                <div class="profile-picture">
                    <img id="profileImage"
                        src="{{ $user->profile_picture ? asset('storage/profile_pictures/' . $user->profile_picture) : asset('sneat/assets/img/avatars/default.jpg') }}"
                        alt="Profile Picture">
                    <div class="change-photo-overlay">
                        {{-- <i class="fas fa-camera me-2"></i> --}}
                        <span class="fs-12px text-white">Ubah Foto</span>
                    </div>
                </div>
                <input type="file" id="photoInput" name="profile_picture" accept="image/*" class="d-none">
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name', $user->name) }}" required>
                <div class="floating-feedback valid">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="floating-feedback invalid">
                    <i class="fas fa-times-circle text-danger"></i>
                </div>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                    name="username" value="{{ old('username', $user->username) }}" required>
                <div class="floating-feedback valid">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="floating-feedback invalid">
                    <i class="fas fa-times-circle text-danger"></i>
                </div>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ old('email', $user->email) }}" required>
                <div class="floating-feedback valid">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="floating-feedback invalid">
                    <i class="fas fa-times-circle text-danger"></i>
                </div>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">No. Telepon</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                    name="phone" value="{{ old('phone', $user->phone) }}" required>
                <div class="floating-feedback valid">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="floating-feedback invalid">
                    <i class="fas fa-times-circle text-danger"></i>
                </div>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <span class="text-white">Simpan Perubahan</span>
                    <div class="spinner-border spinner-border-sm loading-indicator" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('profileForm');
            const photoInput = document.getElementById('photoInput');
            const profileImage = document.getElementById('profileImage');
            const pictureContainer = document.querySelector('.profile-picture-container');

            // Profile picture upload handling
            pictureContainer.addEventListener('click', function() {
                photoInput.click();
            });

            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // File size validation (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        showToast('error', 'Ukuran file terlalu besar. Maksimal 2MB.');
                        this.value = '';
                        return;
                    }

                    // File type validation
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                    if (!validTypes.includes(file.type)) {
                        showToast('error', 'Tipe file tidak valid. Gunakan JPG, PNG, atau GIF.');
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        profileImage.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Real-time form validation
            const inputs = form.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    validateInput(this);
                });
                input.addEventListener('blur', function() {
                    validateInput(this);
                });
            });

            // Form submission handling
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                if (!validateForm()) {
                    showToast('error', 'Mohon periksa kembali data yang dimasukkan');
                    return;
                }

                // Add loading state
                this.classList.add('form-submitting');
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.disabled = true;

                // Submit form
                this.submit();
            });

            // Validation functions
            function validateInput(input) {
                const value = input.value.trim();
                let isValid = true;

                switch (input.id) {
                    case 'email':
                        isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                        break;
                    case 'phone':
                        isValid = /^\+?\d{1,3}?\d{1,14}$/.test(value);
                        break;
                    default:
                        isValid = value.length > 0;
                }

                input.classList.remove('is-valid', 'is-invalid');
                input.classList.add(isValid ? 'is-valid' : 'is-invalid');
                return isValid;
            }

            function validateForm() {
                let isValid = true;
                inputs.forEach(input => {
                    if (!validateInput(input)) {
                        isValid = false;
                    }
                });
                return isValid;
            }

            // Toast notification function
            function showToast(type, message) {
                // You can implement your preferred toast notification here
                alert(message); // Fallback to alert if no toast library is available
            }
        });
    </script>
@endpush
