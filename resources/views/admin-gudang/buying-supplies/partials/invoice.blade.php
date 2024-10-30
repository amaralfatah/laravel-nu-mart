<div class="invoice-print p-5">
    <div class="d-flex justify-content-between flex-row">
        <div class="mb-3">
            <div class="d-flex svg-illustration mb-3 gap-2 align-items-center">
                <span class="app-brand-logo demo">
                    <img src="{{ asset($toko->avatar) }}" alt="logo koperasi" style="max-width: 100px;" class="rounded">
                </span>
                <span class="app-brand-text demo fw-bold ms-50">{{ $toko->nama }}</span>
            </div>
            <p class="mb-1">{{ $toko->kelurahan }}, {{ $toko->kecamatan }}</p>
            <p class="mb-1">{{ $toko->kabupaten }}, {{ $toko->provinsi }} {{ $toko->kode_pos }}</p>
            <p class="mb-0">{{ $toko->hp }}</p>
        </div>
        <div>
            <h5 class="mb-5">{{ $pembelian->invoice }}</h5>
            <div class="mb-1">
                <span>Tanggal:</span>
                <span>{{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('d F Y') }}</span>
            </div>
            <div>
                <span>Tanggal Jatuh Tempo:</span>
                <span>{{ \Carbon\Carbon::parse($pembelian->tanggal_jatuh_tempo)->format('d F Y') }}</span>
            </div>
        </div>
    </div>

    <hr class="mb-5 border border-dark" />

    <div class="row d-flex justify-content-between mb-5">
        <div class="col-sm-6 w-50">
            <h6>Invoice Ke:</h6>
            <p class="mb-1">{{ $pembelian->user->name }}</p>
            <p class="mb-1">{{ $pembelian->user->phone }}</p>
            <p class="mb-0">{{ $pembelian->user->email }}</p>
            <p class="mb-0">{{ $pembelian->user->address }}</p>
        </div>

    </div>
    <div class="table-responsive border border-bottom-0 rounded mb-3">
        <table class="table m-0">
            <thead class="bg-dark">
                <tr>
                    <th class="text-white">Produk</th>
                    <th class="text-white">Variasi</th>
                    <th class="text-white">Kuantitas</th>
                    <th class="text-white">Harga</th>
                    <th class="text-white">Total Harga</th>
                </tr>
            </thead>
            <tbody>

                <!-- Product  -->
                @foreach ($pembelian->inventoriProduk as $item)
                    <tr>
                        <td>{{ $item->produk->nama }}</td>
                        <td>{{ $item->varian->nama ?? '-' }} - {{ $item->subvarian->nama ?? '-' }}</td>
                        <td>{{ $item->kuantitas }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    <div class="table-responsive">
        <table class="table m-0 table-borderless">
            <tbody>
                <tr>


                    <td colspan="3" class="text-end px-0 py-6 w-px-250">
                        <p class="fw-bold text-black mb-0 pt-2"> <span class=" font-normal">Total: </span> Rp
                            {{ number_format($pembelian->total_semua_harga, 0, ',', '.') }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-end px-0 py-6 w-px-250 ">
                        <p>purwakarta, 15 Oktober 2024</p>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-center px-0 py-6 w-px-250">
                        <img src="{{ asset('storage/tanda-tangan') }}/{{ $pembelian->tanda_tangan }}"
                            alt="logo koperasi" width="100px">
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-center px-0 py-6 w-px-250 border-top">
                        <p>Keuangan</p>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <hr class=" my-5 border border-dark">
    <div class="row">
        <div class="col-12">
            <span class="fw-medium">Catatan:</span>
            <span>{{ $pembelian->deskripsi ?? '-' }}</span>
        </div>
    </div>
</div>
