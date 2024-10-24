@extends('layouts.app')
@section('title', 'Edit Profil - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Edit Profil</h3>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mt-4">
            <div class="card-body">

                @php
                    $route = '';

                    switch (auth()->user()->role) {
                        case 'admingudang':
                            $route = route('admingudang.profile.update', $user->id);
                            break;
                        case 'kasir':
                            $route = route('kasir.profile.update', $user->id);
                            break;
                        case 'manager':
                            $route = route('manager.profile.update', $user->id);
                            break;
                        case 'keuangan':
                            $route = route('keuangan.profile.update', $user->id);
                            break;
                        case 'investor':
                            $route = route('investor.profile.update', $user->id);
                            break;
                        case 'supplier':
                            $route = route('supplier.profile.update', $user->id);
                            break;
                        default:
                            $route = route('user.profile.update', $user->id);
                            break;
                    }
                @endphp

                <form action="{{ $route }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Profile Picture -->
                    <div class="row mb-4">
                        <label class="col-sm-2 fw-semibold text-black" for="profile_picture">Foto Profil</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="d-flex align-items-start align-items-sm-center gap-3 pb-4 border-bottom">
                                <img src="{{ !$user->profile_picture || $user->profile_picture === 'default.jpg' || !file_exists(public_path($user->profile_picture)) ? asset('sneat/assets/img/avatars/1.png') : asset($user->profile_picture) }}"
                                    alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                                <div class="button-wrapper">
                                    <label for="profile_picture" class="btn btn-primary me-3 mb-4" tabindex="0">
                                        <span class="d-none d-sm-block">Upload new photo</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="profile_picture" name="profile_picture"
                                            class="account-file-input" hidden accept="image/png, image/jpeg" />
                                    </label>
                                    <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                        <i class="bx bx-reset d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Reset</span>
                                    </button>
                                    <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="name">Nama</label>
                        <div class="col-sm-10 col-md-8">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name', $user->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="username">Username</label>
                        <div class="col-sm-10 col-md-8">
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                id="username" name="username" value="{{ old('username', $user->username) }}">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="role">Peran</label>
                        <div class="col-sm-10 col-md-8">
                            <input type="text" class="form-control" id="role"
                                value="{{ Str::ucfirst($user->role) }}" readonly>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="email">Alamat Email</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i data-feather="mail"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $user->email) }}">
                            </div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="phone">No HP / Whatsapp</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i data-feather="phone"></i></span>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                    id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="phone">Alamat</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="row g-6 mb-3">
                                <!-- Province -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="province">Provinsi</label>
                                    <select
                                        class="form-select js-example-templating @error('provinsi') is-invalid @enderror"
                                        id="province" name="provinsi">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province['id'] }}"
                                                {{ $user->provinsi == $province['name'] ? 'selected' : '' }}>
                                                {{ $province['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('provinsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Regency -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="regency">Kabupaten</label>
                                    <select
                                        class="form-select js-example-templating @error('kabupaten') is-invalid @enderror"
                                        id="regency" name="kabupaten" {{ empty($user->kabupaten) ? 'disabled' : '' }}>
                                        <option value="">Pilih Kabupaten</option>
                                        @if ($user->kabupaten)
                                            <option value="current" selected>{{ $user->kabupaten }}</option>
                                        @endif
                                    </select>
                                    @error('kabupaten')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- District -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="district">Kecamatan</label>
                                    <select
                                        class="form-select js-example-templating @error('kecamatan') is-invalid @enderror"
                                        id="district" name="kecamatan" {{ empty($user->kecamatan) ? 'disabled' : '' }}>
                                        <option value="">Pilih Kecamatan</option>
                                        @if ($user->kecamatan)
                                            <option value="current" selected>{{ $user->kecamatan }}</option>
                                        @endif
                                    </select>
                                    @error('kecamatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Village -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="village">Kelurahan</label>
                                    <select
                                        class="form-select js-example-templating @error('kelurahan') is-invalid @enderror"
                                        id="village" name="kelurahan" {{ empty($user->kelurahan) ? 'disabled' : '' }}>
                                        <option value="">Pilih Kelurahan</option>
                                        @if ($user->kelurahan)
                                            <option value="current" selected>{{ $user->kelurahan }}</option>
                                        @endif
                                    </select>
                                    @error('kelurahan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Hidden inputs for selected values -->
                                <input type="hidden" name="provinsi" id="selected_province"
                                    value="{{ $user->provinsi }}">
                                <input type="hidden" name="kabupaten" id="selected_regency"
                                    value="{{ $user->kabupaten }}">
                                <input type="hidden" name="kecamatan" id="selected_district"
                                    value="{{ $user->kecamatan }}">
                                <input type="hidden" name="kelurahan" id="selected_village"
                                    value="{{ $user->kelurahan }}">

                                <!-- Postal Code -->
                                <div class="col mb-3">
                                    <label class="form-label" for="postal_code">Kode Pos</label>
                                    <input type="text" class="form-control @error('kode_pos') is-invalid @enderror"
                                        id="postal_code" name="kode_pos" value="{{ $user->kode_pos }}">
                                    @error('kode_pos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Detail Address -->
                            <label class="form-label" for="address">Alamat Detail</label>
                            <textarea name="address" id="address" rows="4" class="form-control @error('address') is-invalid @enderror">{{ $user->address }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="row mb-3 mt-5">
                        <label class="col-sm-2 fw-semibold text-black" for="password">Kata Sandi</label>
                        <div class="col-sm-10 col-md-8 form-password-toggle">
                            <div class="input-group input-group-merge">
                                <input type="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    placeholder="Biarkan kosong jika tidak ingin mengubah">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Confirmation -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="password_confirmation">Konfirmasi Kata
                            Sandi</label>
                        <div class="col-sm-10 col-md-8 form-password-toggle">
                            <div class="input-group input-group-merge">
                                <input type="password" id="password_confirmation" class="form-control"
                                    name="password_confirmation" placeholder="Konfirmasi kata sandi baru">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Submit Button -->
                    <div class="row mb-3">
                        <label class="col-sm-2"></label>
                        <div class="col-sm-10 col-md-8 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bx bx-save me-2"></i>
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <!-- / select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush

@push('scripts')
    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/pages-account-settings-account.js"></script>

    <!-- / datepicker -->
    <script>
        $(document).ready(function() {
            $(".js-example-templating").select2({
                templateResult: formatState,
                theme: 'bootstrap-5'
            });

            // Fungsi untuk menampilkan opsi dengan atau tanpa gambar
            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                if (imageUrl) {
                    // Jika ada gambar, tampilkan gambar dan teks
                    var $state = $(
                        '<span><img src="' + imageUrl + '" class="rounded-circle" width="30px" /> ' +
                        state.text + '</span>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize select2
            $('.js-example-templating').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Cache for selected values
            const selectedValues = {
                province: $('#selected_province').val(),
                regency: $('#selected_regency').val(),
                district: $('#selected_district').val(),
                village: $('#selected_village').val()
            };

            // Only load initial data if we have selected values
            if (selectedValues.province) {
                const provinceId = $('#province').val();
                if (provinceId) {
                    loadRegencies(provinceId, true);
                }
            }

            // Optimized loading functions
            function loadRegencies(provinceId, isInitial = false) {
                if (!provinceId) return;

                $.ajax({
                    url: `/api/wilayah`,
                    type: 'GET',
                    data: {
                        type: 'regencies',
                        id: provinceId
                    },
                    success: function(data) {
                        populateSelect('regency', data, selectedValues.regency, isInitial);
                    }
                });
            }

            function loadDistricts(regencyId, isInitial = false) {
                if (!regencyId) return;

                $.ajax({
                    url: `/api/wilayah`,
                    type: 'GET',
                    data: {
                        type: 'districts',
                        id: regencyId
                    },
                    success: function(data) {
                        populateSelect('district', data, selectedValues.district, isInitial);
                    }
                });
            }

            function loadVillages(districtId, isInitial = false) {
                if (!districtId) return;

                $.ajax({
                    url: `/api/wilayah`,
                    type: 'GET',
                    data: {
                        type: 'villages',
                        id: districtId
                    },
                    success: function(data) {
                        populateSelect('village', data, selectedValues.village, isInitial);
                        if (isInitial && selectedValues.village) {
                            handlePostalCode(true);
                        }
                    }
                });
            }

            function populateSelect(elementId, data, selectedValue, isInitial) {
                const select = $(`#${elementId}`);
                let options = `<option value="">Pilih ${getLabel(elementId)}</option>`;

                data.forEach(item => {
                    const selected = item.name === selectedValue ? 'selected' : '';
                    options += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                });

                select.html(options).prop('disabled', false);

                if (isInitial && selectedValue) {
                    const nextLoad = {
                        regency: loadDistricts,
                        district: loadVillages,
                        village: null
                    };

                    if (nextLoad[elementId]) {
                        nextLoad[elementId](select.val(), true);
                    }
                }
            }

            function getLabel(elementId) {
                const labels = {
                    regency: 'Kabupaten',
                    district: 'Kecamatan',
                    village: 'Kelurahan'
                };
                return labels[elementId];
            }

            // Optimized postal code handler
            function handlePostalCode(isInitial = false) {
                const selectedLocation = {
                    province: $('#province option:selected').text().trim(),
                    regency: $('#regency option:selected').text().trim(),
                    district: $('#district option:selected').text().trim(),
                    village: $('#village option:selected').text().trim()
                };

                if (!selectedLocation.village || selectedLocation.village.includes('Pilih')) {
                    return;
                }

                if (!isInitial) {
                    $('#postal_code').val('Mencari kode pos...');
                }

                $.ajax({
                    url: 'https://kodepos.vercel.app/search',
                    type: 'GET',
                    data: {
                        q: selectedLocation.village
                    },
                    success: function(response) {
                        if (response.statusCode !== 200 || !response.data.length) {
                            $('#postal_code').val('');
                            return;
                        }

                        const matchedLocation = findMatchingLocation(response.data, selectedLocation);
                        $('#postal_code').val(matchedLocation ? matchedLocation.code : '');
                    },
                    error: function() {
                        $('#postal_code').val('');
                    }
                });
            }

            function findMatchingLocation(data, selected) {
                const normalizeString = str => str.toLowerCase()
                    .replace(/^(kota|kabupaten|administrasi)\s+/i, '')
                    .replace(/\s+/g, ' ')
                    .trim();

                return data.find(item => {
                    const normalized = {
                        province: normalizeString(item.province),
                        regency: normalizeString(item.regency),
                        district: normalizeString(item.district),
                        village: normalizeString(item.village)
                    };

                    const selectedNormalized = {
                        province: normalizeString(selected.province),
                        regency: normalizeString(selected.regency),
                        district: normalizeString(selected.district),
                        village: normalizeString(selected.village)
                    };

                    return normalized.village === selectedNormalized.village &&
                        normalized.district === selectedNormalized.district;
                });
            }

            // Event handlers
            $('#province').on('change', function() {
                $('#selected_province').val($(this).find('option:selected').text());
                loadRegencies($(this).val());
            });

            $('#regency').on('change', function() {
                $('#selected_regency').val($(this).find('option:selected').text());
                loadDistricts($(this).val());
            });

            $('#district').on('change', function() {
                $('#selected_district').val($(this).find('option:selected').text());
                loadVillages($(this).val());
            });

            $('#village').on('change', function() {
                const villageName = $(this).find('option:selected').text();
                if (villageName && !villageName.includes('Pilih')) {
                    $('#selected_village').val(villageName);
                    handlePostalCode();
                }
            });
        });
    </script>
@endpush
