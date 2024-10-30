<!-- / table supplies -->
<table class="table-striped table" id="sentOrder">
    <thead>
        <tr>
            <th>ID Pesanan</th>
            <th>Produk</th>
            <th>Total Harga</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Pembeli</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody class="table-border-bottom-0">
        @foreach ($orders as $order)
            @if ($order->status == 'dikirim')
                <tr>
                    <td>{{ Str::limit($order->id, 12) }}</td>
                    <td>
                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                            <div class="avatar-wrapper">
                                <div class="avatar avatar-sm me-3">
                                    @if ($order->orderItem->first()->subVarian->variasi->produk->fotoProduk->first())
                                        <img class="rounded-2"
                                            src="{{ asset('fotoproduk') }}/{{ $order->orderItem->first()->subVarian->variasi->produk->fotoProduk->first()->nama }}"
                                            alt="product-Wooden Chair">
                                    @else
                                        <img class="rounded-2" src="{{ asset('sneat/assets/img/elements/1.jpg') }}"
                                            alt="default-product">
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex flex-column">
                                <h6 class="text-heading mb-0">
                                    {{ $order->orderItem->first()->product_name }}
                                    @if ($order->orderItem->count() > 1)
                                        <small>+{{ $order->orderItem->count() - 1 }} Lainnya</small>
                                    @endif
                                </h6>
                                <small>Variant: {{ $order->orderItem->first()->variant_name }} -
                                    {{ $order->orderItem->first()->subvariant_name }}</small>
                            </div>
                        </div>
                    </td>
                    <td>Rp. {{ number_format($order->final_price, 0, ',', '.') }}</td>
                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                    <td>
                        @switch($order->status)
                            @case('belum_bayar')
                                <span class="badge rounded-pill bg-label-warning">Belum Bayar</span>
                            @break

                            @case('menunggu_konfirmasi')
                                <span class="badge rounded-pill bg-label-info">Menunggu Konfirmasi</span>
                            @break

                            @case('dikemas')
                                <span class="badge rounded-pill bg-label-primary">Dikemas</span>
                            @break

                            @case('dikirim')
                                <span class="badge rounded-pill bg-label-info">Dikirim</span>
                            @break

                            @case('selesai')
                                <span class="badge rounded-pill bg-label-success">Selesai</span>
                            @break

                            @case('pengembalian_pending')
                            @case('pengembalian_diproses')

                            @case('pengembalian_diterima')
                                <span class="badge rounded-pill bg-label-warning">Pengembalian</span>
                            @break

                            @case('pengembalian_ditolak')
                                <span class="badge rounded-pill bg-label-danger">Pengembalian Ditolak</span>
                            @break

                            @case('pembatalan_pending')
                            @case('pembatalan_diterima')
                                <span class="badge rounded-pill bg-label-danger">Dibatalkan</span>
                            @break

                            @default
                                <span class="badge rounded-pill bg-label-secondary">{{ $order->status }}</span>
                        @endswitch
                    </td>
                    <<td>
                        @if ($order->user->profile_picture)
                            <img class="rounded-circle"
                                src="{{ asset('storage/profile_pictures/' . $order->user->profile_picture) }}"
                                alt="foto {{ $order->user->name }}" width="35px">
                        @else
                            <img class="rounded-circle" src="{{ asset('sneat/assets/img/avatars/1.png') }}"
                                alt="default avatar" width="35px">
                        @endif
                        <span>{{ $order->user->name }}</span>
                        </td>
                        <td>
                            <a class="fw-bold me-3 text-black"
                                href="{{ route('kasir.management-pesanan.pesanan-masuk.detail', ['id' => $order->id]) }}">Detail</a>

                            @if ($order->status == 'menunggu_konfirmasi')
                                <form class="d-inline"
                                    action="{{ route('kasir.management-pesanan.pesanan-masuk.update') }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input name="order_id" type="hidden" value="{{ $order->id }}">
                                    <input name="status" type="hidden" value="dikemas">
                                    <button class="btn btn-link text-primary-custom fw-bold p-0" type="submit">
                                        Kemas
                                    </button>
                                </form>
                            @endif

                            @if ($order->status == 'dikemas')
                                <form class="d-inline"
                                    action="{{ route('kasir.management-pesanan.pesanan-masuk.update') }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input name="order_id" type="hidden" value="{{ $order->id }}">
                                    <input name="status" type="hidden" value="dikirim">
                                    <button class="btn btn-link text-primary-custom fw-bold p-0" type="submit">
                                        Kirim
                                    </button>
                                </form>
                            @endif

                            @if (in_array($order->status, ['pengembalian_pending', 'pengembalian_diproses']))
                                <a class="text-primary-custom fw-bold" data-bs-toggle="modal"
                                    data-bs-target="#confirmationReturnOrder" data-order-id="{{ $order->id }}"
                                    href="#!">Proses
                                    Pengembalian</a>
                            @endif
                        </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
