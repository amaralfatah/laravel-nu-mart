@extends('user.layouts.sub-app')
@section('title', 'Ganti Kata Sandi')

@push('styles')
    <style>
        .password-input-group {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #666;
            cursor: pointer;
        }

        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        }

        .btn-primary {
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .invalid-feedback {
            margin-top: 5px;
            font-size: 12px;
        }

        .form-text {
            font-size: 13px;
            color: #6c757d;
        }

        .char-count {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
    </style>
@endpush

@section('content')
    <x-user-header-back-title title="Ganti Kata Sandi" href="{{ route('user.accounts.settings') }}" />

    <div class="container custom-container py-4 d-flex flex-column">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <form action="{{ route('user.accounts.password.update') }}" method="POST"
            class="d-flex flex-column gap-4 flex-grow-1">
            @method('PUT')
            @csrf

            <div class="form-group">
                <label class="form-label text-dark fw-bold mb-2" for="current_password">Kata Sandi Saat Ini</label>
                <div class="password-input-group">
                    <input id="current_password" class="form-control @error('current_password') is-invalid @enderror"
                        type="password" name="current_password">
                    <button type="button" class="password-toggle" data-target="current_password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <a href="#" class="form-text d-flex justify-content-end text-primary text-decoration-none mt-2">
                    <i class="bi bi-question-circle me-1"></i>
                    Lupa kata sandi?
                </a>
            </div>

            <div class="form-group">
                <label class="form-label text-dark fw-bold mb-2" for="new_password">Kata Sandi Baru</label>
                <div class="password-input-group">
                    <input id="new_password" class="form-control @error('new_password') is-invalid @enderror"
                        type="password" name="new_password">
                    <button type="button" class="password-toggle" data-target="new_password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="char-count">
                    <span id="char-length">0</span>/8 karakter minimal
                </div>
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label text-dark fw-bold mb-2" for="new_password_confirmation">
                    Konfirmasi Kata Sandi Baru
                </label>
                <div class="password-input-group">
                    <input id="new_password_confirmation"
                        class="form-control @error('new_password_confirmation') is-invalid @enderror" type="password"
                        name="new_password_confirmation">
                    <button type="button" class="password-toggle" data-target="new_password_confirmation">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('new_password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex-grow-1"></div>

            <div class="mt-auto">
                <button type="submit"
                    class="btn btn-primary rounded-lg w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-shield-lock"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const toggleButtons = document.querySelectorAll('.password-toggle');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            });

            // Character counter for new password
            const newPassword = document.getElementById('new_password');
            const charLength = document.getElementById('char-length');
            const charCount = document.querySelector('.char-count');

            newPassword.addEventListener('input', function() {
                const length = this.value.length;
                charLength.textContent = length;

                if (length >= 8) {
                    charCount.style.color = '#198754';
                } else {
                    charCount.style.color = '#6c757d';
                }
            });

            // Password confirmation matcher
            const confirmation = document.getElementById('new_password_confirmation');
            confirmation.addEventListener('input', function() {
                if (this.value === newPassword.value) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    </script>
@endpush
