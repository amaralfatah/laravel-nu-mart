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

    public static function showByID($id = null) {
        if ($id) {
            return OrderModel::with('orderItem.subVarian.variasi.produk.fotoProduk','orderItem.subVarian.variasi.produk.koleksi', 'user.alamat',)->find($id);
        }
        return OrderModel::with('orderItem.subVarian.variasi.produk.fotoProduk','orderItem.subVarian.variasi.produk.koleksi', 'user.alamat')->latest()->get();

    }
}
