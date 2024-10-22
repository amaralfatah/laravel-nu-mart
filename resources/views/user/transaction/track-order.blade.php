@extends('user.layouts.app')
@section('title', 'Lacak Pesanan')

@push('styles')
    <style>
        .timeline {
            position: relative;
            margin-top: 20px;
            padding-left: 0;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 18px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #e0e0e0;
        }

        .timeline-item {
            position: relative;
            padding-left: 45px;
            margin-bottom: 20px;
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            left: 10px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #ccc;
            border: 2px solid #e0e0e0;
        }

        .timeline-item.completed:before {
            background-color: #4CAF50;
            border-color: #4CAF50;
        }

        .timeline-item .timeline-content {
            padding: 12px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .timeline-item h6 {
            font-weight: bold;
            color: #555;
        }

        .container-header {

            color: white;
            padding: 10px;
            border-radius: 8px;
        }
    </style>
@endpush

@section('content')
    <x-user-header-back-title href="{{ route('user.transactions') }}" title="Lacak Pesanan" />

    <div class="page-content-wrapper">
        <div class="container bg-white p-3" style="min-height: 90vh;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span>Nomor Resi: <strong>#9R9G87R</strong></span>
                <button class="btn btn-outline-primary btn-sm" onclick="copyResi()">Salin Resi</button>
            </div>

            <div class="container-header mb-3 bg-primary">
                <div class="row">
                    <div class="col-6 d-flex flex-column">
                        <strong>Penjual</strong>
                        <span class="text-white fs-14px">1234 Elm Street<br>Springfield, IL 62701</span>
                    </div>
                    <div class="col-6 d-flex flex-column">
                        <strong>Pembeli</strong>
                        <span class="text-white fs-14px">5678 Maple Avenue<br>Seattle, WA 98101</span>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <strong class="text-dark">Layanan Pengiriman</strong>
                <p>JNT Cargo</p>
            </div>

            <div class="mb-3">
                <strong class="text-dark">Tanggal Pengiriman</strong>
                <p>20 Sept 2023</p>
            </div>

            <div class="mb-3 pt-3 border-top">
                <span class="text-muted">Riwayat Pengiriman</span>
            </div>

            <div class="timeline">
                <div class="timeline-item completed">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Jumat, 16 Aug 2020, 11:01 WIB</span>
                        <span class="fs-14px text-secondary">Paket telah diterima oleh pembeli</span>
                    </div>
                </div>
                <div class="timeline-item ">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Kamis, 15 Aug 2020, 17:45 WIB</span>
                        <span class="fs-14px text-secondary">Paket sedang dalam pengantaran oleh kurir</span>
                    </div>
                </div>
                <div class="timeline-item ">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Kamis, 15 Aug 2020, 12:30 WIB</span>
                        <span class="fs-14px text-secondary">Paket telah sampai di kota tujuan</span>
                    </div>
                </div>
                <div class="timeline-item ">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Rabu, 14 Aug 2020, 09:45 WIB</span>
                        <span class="fs-14px text-secondary">Paket sedang dalam perjalanan ke tujuan</span>
                    </div>
                </div>
                <div class="timeline-item ">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Selasa, 13 Aug 2020, 14:15 WIB</span>
                        <span class="fs-14px text-secondary">Paket sedang diproses untuk pengiriman</span>
                    </div>
                </div>
                <div class="timeline-item ">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Senin, 12 Aug 2020, 10:00 WIB</span>
                        <span class="fs-14px text-secondary">Pesanan telah diterima di gudang</span>
                    </div>
                </div>
                <div class="timeline-item ">
                    <div class="timeline-content d-flex flex-column">
                        <span class="fs-6 fw-bold">Senin, 12 Aug 2020, 08:30 WIB</span>
                        <span class="fs-14px text-secondary">Pesanan telah dibuat oleh pembeli</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function copyResi() {
            const resiText = '#9R9G87R';
            navigator.clipboard.writeText(resiText).then(() => {
                alert('Nomor Resi berhasil disalin');
            });
        }
    </script>
@endpush
