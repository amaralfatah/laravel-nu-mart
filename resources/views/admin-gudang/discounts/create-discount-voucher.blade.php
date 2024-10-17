@extends('layouts.app')
@section('title', 'Tambah Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Buat Diskon Voucher</h3>
        </div>

        <!-- / alert -->
        @component('components.alert', ['type' => 'danger', 'message' => 'Semua form harus diisi!'])
        @endcomponent

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                @include('admin-gudang.discounts.partials.form-discount-voucher')
            </div>
        </div>
    </div>
@endsection


@push('styles')
    <!-- Date Range Picker -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/moment/moment.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/daterangepicker/daterangepicker.css">
@endpush

@push('scripts')
    <!-- radio detail voucher -->
    <script>
        // Fungsi untuk menampilkan atau menyembunyikan input kode voucher
        document.addEventListener('DOMContentLoaded', function() {
            const radioRupiahVoucher = document.getElementById('radio_rupiah_voucher');
            const radioPersenVoucher = document.getElementById('radio_persen_voucher');
            const inputRupiahVoucher = document.getElementById('input_rupiah_voucher');
            const inputPersenVoucher = document.getElementById('input_persen_voucher');
            const fieldRupiahVoucher = document.getElementById('field_rupiah_voucher');
            const fieldPersenVoucher = document.getElementById('field_persen_voucher');
            const fieldMaxPotonganVoucher = document.getElementById('field_max_potongan_diskon');

            // Event listener ketika radio button berubah
            radioRupiahVoucher.addEventListener('change', function() {
                if (this.checked) {
                    inputRupiahVoucher.classList.remove('d-none'); // hapuskan d-none untuk menampilkan
                    inputPersenVoucher.classList.add('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldPersenVoucher.value = ''; // Reset (kosongkan) input persen diskon
                    fieldMaxPotonganVoucher.value = '' // Reset (kosongkan) input max potongan
                }
            });

            radioPersenVoucher.addEventListener('change', function() {
                if (this.checked) {
                    inputRupiahVoucher.classList.add('d-none'); // Tambahkan d-none untuk menampilkan
                    inputPersenVoucher.classList.remove('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldRupiahVoucher.value = ''; // Reset (kosongkan) input rupiah disko
                }
            });
        });
    </script>


    <!-- daterange picker -->
    <script>
        $(function() {
            $('input[name="voucher_periode"]').daterangepicker({
                timePicker: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(32, 'hour'),
                locale: {
                    format: 'M/DD hh:mm A'
                }
            });
        });
    </script>


    <!-- radio jenis voucher -->
    <script>
        // Fungsi untuk menampilkan atau menyembunyikan input kode voucher
        document.addEventListener('DOMContentLoaded', function() {
            const radioOtomatisDiterapkan = document.getElementById('radio_otomatis_diterapkan');
            const radioKodeVoucher = document.getElementById('radio_kode_voucher');
            const kodeVoucherInput = document.getElementById('kode_voucher_input');
            const fieldKodeVoucher = document.getElementById('field_kode_voucher');


            // Event listener ketika radio button berubah
            radioOtomatisDiterapkan.addEventListener('change', function() {
                if (this.checked) {
                    kodeVoucherInput.classList.add('d-none'); // Tambahkan d-none untuk sembunyikan
                    fieldKodeVoucher.value = ''; // Reset (kosongkan) input kode voucher
                }
            });

            radioKodeVoucher.addEventListener('change', function() {
                if (this.checked) {
                    kodeVoucherInput.classList.remove('d-none'); // Pastikan d-block dihapus
                }
            });
        });
    </script>

    <script>
        $(function() {
            $('input[name="discount_periode"]').daterangepicker({
                timePicker: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(32, 'hour'),
                locale: {
                    format: 'M/DD hh:mm A'
                }
            });
        });
    </script>
    <script>
        // Batasi input persentase
        document.getElementById('field_persen_diskon').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, ''); // Menghapus karakter non-digit
            if (this.value > 99) {
                this.value = 99; // Maksimal 2 digit
            }
        });
    </script>
@endpush
