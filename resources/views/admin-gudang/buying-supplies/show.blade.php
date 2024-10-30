@extends('layouts.app')
@section('title', 'Detail Pembelian - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold fs-1 text-black">Detail Pembelian</h3>
        </div>

        <!-- / form pembelian -->
        <div class="card mt-4">
            <div class="card-body">
                @include('admin-gudang.buying-supplies.partials.invoice')
                <!-- / print -->
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-12 d-flex justify-content-end">
                        <a href="{{ route('pembelian-pemasok.index') }}" type="button"
                            class="btn btn-outline-dark me-2">Kembali</a>
                        <a href="{{ route('pembelian-pemasok.invoice', $pembelian->id) }}" target="_blank"
                            class="btn btn-primary-custom"><span><i data-feather="printer"></i></span>
                            Print</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
