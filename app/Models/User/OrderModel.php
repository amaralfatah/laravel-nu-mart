<?php

namespace App\Models\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    const STATUS_BELUM_BAYAR = 'belum_bayar';
    const STATUS_MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';
    const STATUS_DIKEMAS = 'dikemas';
    const STATUS_DIKIRIM = 'dikirim';
    const STATUS_SELESAI = 'selesai';
    const STATUS_PENGEMBALIAN_SELESAI = 'pengembalian_selesai';
    const STATUS_PENGEMBALIAN_DITERIMA = 'pengembalian_diterima';
    const STATUS_PENGEMBALIAN_DITOLAK = 'pengembalian_ditolak';
    const STATUS_PENGEMBALIAN_PENDING = 'pengembalian_pending';
    const STATUS_PENGEMBALIAN_DIPROSES = 'pengembalian_diproses';
    const STATUS_PEMBATALAN_PENDING = 'pembatalan_pending';
    const STATUS_PEMBATALAN_DITERIMA = 'pembatalan_diterima';
    const STATUS_PEMBATALAN_DITOLAK = 'pembatalan_ditolak';

    public static $validStatuses = [
        'belum_bayar',
        'menunggu_konfirmasi',
        'dikemas',
        'dikirim',
        'selesai',
        'pengembalian_selesai',
        'pengembalian_diterima',
        'pengembalian_ditolak',
        'pengembalian_pending',
        'pengembalian_diproses',
        'pembatalan_pending',
        'pembatalan_diterima',
        'pembatalan_ditolak',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orderItem()
    {
        return $this->hasMany(OrderItemModel::class, 'order_id');
    }

    public static function showByidUser($id)
    {
        return OrderModel::with('orderItem.subVarian.variasi.produk.fotoProduk', 'user')->where('user_id', $id)->latest()->get();
    }

    public static function showByID($id = null)
    {
        if ($id) {
            return OrderModel::with('orderItem.subVarian.variasi.produk.fotoProduk', 'orderItem.subVarian.variasi.produk.koleksi', 'user.alamat',)->find($id);
        }
        return OrderModel::with('orderItem.subVarian.variasi.produk.fotoProduk', 'orderItem.subVarian.variasi.produk.koleksi', 'user.alamat')->latest()->get();
    }
}
