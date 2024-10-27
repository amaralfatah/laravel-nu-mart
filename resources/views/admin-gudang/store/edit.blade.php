{{-- admin-gudang/store/edit --}}

@extends('layouts.app')
@section('title', 'Pengaturan Toko - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Pengaturan Toko</h3>
        </div>

        <!-- / alert -->
        @if (session('success'))
            @component('components.alert', ['type' => 'success', 'message' => session('success')])
            @endcomponent
        @elseif(session('error'))
            @component('components.alert', ['type' => 'danger', 'message' => session('error')])
            @endcomponent
        @elseif($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif



        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                @include('admin-gudang.store.partials.form-control')
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/pages/page-auth.css" />
@endpush

@push('scripts')
    <!-- vendor -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/pages-account-settings-account.js"></script>
    <script src="{{ asset('sneat') }}/assets/js/forms-extras.js"></script>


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

    {{-- wilayah --}}
    <script>
        // Mengambil data kabupaten berdasarkan provinsi yang dipilih
        document.getElementById('province').addEventListener('change', function() {
            const provinceId = this.value;
            const provinceName = this.options[this.selectedIndex].text; // Ambil nama provinsi yang dipilih
            document.getElementById('selected_province').value = provinceName;

            fetch(`{{ url('admingudang/pengaturan/toko/wilayah') }}?type=regencies&id=` + provinceId + ``)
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

            fetch(`{{ url('admingudang/pengaturan/toko/wilayah') }}?type=districts&id=` + regencyId + ``)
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

            fetch(`{{ url('admingudang/pengaturan/toko/wilayah') }}?type=villages&id=` + districtId + ``)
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
            const villageName = this.options[this.selectedIndex].text; // Ambil nama kelurahan yang dipilih
            document.getElementById('selected_village').value = villageName;

            const selectedProvince = toTitleCase(document.getElementById('province').options[document
                .getElementById('province').selectedIndex].text.trim());
            let selectedRegency = toTitleCase(document.getElementById('regency').options[document.getElementById(
                'regency').selectedIndex].text.trim());
            const selectedDistrict = toTitleCase(document.getElementById('district').options[document
                .getElementById('district').selectedIndex].text.trim());

            // Hapus kata "Kabupaten" atau "Kota" dari regency jika ada
            selectedRegency = removeKabupatenKota(selectedRegency);

            // Fetch kode pos berdasarkan nama kelurahan
            fetch(`https://kodepos.vercel.app/search/?q=${villageName}`)
                .then(response => {
                    return response.json();
                })
                .then(data => {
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
                            document.getElementById('postal_code').value = 'Kode pos tidak ditemukan';
                        }
                    } else {
                        document.getElementById('postal_code').value = 'Kode pos tidak ditemukan';
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan saat mengambil data kode pos.');
                });
        });
    </script>

    {{-- hapus rekeming --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-rekening');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const rekeningId = this.getAttribute('data-id');
                    console.log(`Tombol hapus diklik untuk rekening ID: ${rekeningId}`);

                    const confirmation = confirm("Apakah Anda yakin ingin menghapus rekening ini?");
                    console.log(`Konfirmasi hapus: ${confirmation}`);

                    if (confirmation) {
                        console.log(`Mengirim permintaan DELETE untuk rekening ID: ${rekeningId}`);
                        fetch(`/admingudang/pengaturan/toko/rekening/${rekeningId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json',
                                },
                            })
                            .then(response => {
                                console.log('Respons dari server diterima:', response);
                                return response.json();
                            })
                            .then(data => {
                                console.log('Data yang diterima setelah penghapusan:', data);
                                if (data.success) {
                                    this.closest('[data-repeater-item]').remove();
                                    alert(data.success);
                                    console.log(`Rekening ID: ${rekeningId} berhasil dihapus.`);
                                } else {
                                    alert(data.error);
                                    console.log(`Gagal menghapus rekening: ${data.error}`);
                                }
                            })
                            .catch(error => {
                                alert('Terjadi kesalahan saat menghapus rekening.');
                                console.error('Kesalahan:', error);
                            });
                    } else {
                        console.log('Penghapusan dibatalkan oleh pengguna.');
                    }
                });
            });
        });
    </script>
@endpush
