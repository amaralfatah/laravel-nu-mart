<div class="container">
    <div class="header">
        <span class="d-flex align-items-center gap-2 p-2">
            <img alt="Nu Mart Logo" src="{{ asset('assets') }}/images/logo-koperasi.png" width="150" />
            <span class="font-bold fs-3"> NU Mart</span>
        </span>
        <span class="font-bold p-2">
            @if ($data->payment_method == 'Cash On Delivery (COD) - Bayar di tempat')
                Non Tunai
            @else
                Tunai
            @endif
        </span>
    </div>
    <hr>
    <div class="row mb-2">
        <div class="col-6">
            <strong>
                Belum ada database invoice
            </strong> <br>
            <span>
                {{ $data->shipping_method }}
            </span>
            <p class="mt-2 mb-0">
                Berat:
                <strong>
                    {{ number_format($data->orderItem->first()->subVarian->variasi->produk->berat, 0, ',', '.') }} KG
                </strong>
            </p>
            <p>
                Ongkir:
                <del>
                    BELUM ADA DATA
                </del>
            </p>
        </div>
        <div class="col-6">
            <div class="barcode">
                <img alt="Barcode"
                    src="https://barcode.tec-it.com/barcode.ashx?data={{ 'api kurir' }}&translate-esc=on"
                    width="auto" height="120" />
            </div>
        </div>
    </div>

    <div class="row mb-2 mx-2 ">
        <div class="note text-center">
            <span>
                Penjual
                <strong>
                    tidak perlu
                </strong>
                bayar apapun ke kurir, sudah dibayarkan otomatis
            </span>
        </div>
    </div>

    <div class="row mb-3">
        @foreach ($data->user->alamat->where('is_active', true) as $alamatData)
            <div class="col-6">
                <div>
                    <strong>
                        Kepada:
                    </strong>
                    <br />
                    <strong>
                        {{ Str::title($alamatData->nama) }},
                    </strong>
                    <br />
                    {{ Str::title($alamatData->alamat) }}, {{ Str::title($alamatData->kelurahan) }},
                    {{ Str::title($alamatData->kecamatan) }}, {{ Str::title($alamatData->kabupaten) }},
                    {{ Str::title($alamatData->provinsi) }}, {{ $alamatData->kode_pos }}
                    <br>
                    {{ $alamatData->hp }}
                </div>
            </div>
        @endforeach
        <div class="col-6">
            <div>
                <strong>
                    Dari:
                </strong>
                <br />
                {{ Str::title($toko->first()->nama) }}, {{ Str::title($toko->first()->alamat) }},
                {{ Str::title($toko->first()->kabupaten) }},
                {{ Str::title($toko->first()->provinsi) }}, {{ $toko->first()->kode_pos }}
                <br>
                {{ $toko->first()->hp }}
            </div>
        </div>
    </div>
    <div class="product-info">
        <table>
            <tr>
                <th width="70%">
                    Produk
                </th>
                <th width="20%">
                    Varian
                </th>
                <th width="10%">
                    Jumlah
                </th>
            </tr>
            @foreach ($data->orderItem as $orderItemvalue)
                <tr>
                    <td>
                        {{-- @dd($orderItemvalue) --}}
                        Kategori {{ $orderItemvalue->subVarian->variasi->produk->koleksi->nama }} <br>
                        {{ Str::limit(str_replace(substr($orderItemvalue->subVarian->variasi->produk->nama, 3, 5), '****', $orderItemvalue->subVarian->variasi->produk->nama), 50) }}
                    </td>
                    <td>
                        {{ $orderItemvalue->subVarian->variasi->nama }} - {{ $orderItemvalue->subVarian->nama }}
                    </td>
                    <td>
                        {{ $orderItemvalue->qty }} Pcs
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
