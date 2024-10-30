<?php

namespace App\Models\User;

use App\Models\User;
use App\Models\Admingudang\ProdukModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavoriteModel extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product() {
        return $this->belongsTo(ProdukModel::class, 'product_id');
    }

    public static function showData($id = null) {
        if ($id) {
            return FavoriteModel::with('user.alamat', 'product.variasi', 'product.koleksi', 'product.fotoProduk')->find($id);
        }
        return FavoriteModel::with('user.alamat', 'product.variasi', 'product.koleksi', 'product.fotoProduk')->latest()->get();
    }

    public static function showByidUser($id) {
        return FavoriteModel::with('user.alamat', 'product.variasi.subVariasi', 'product.koleksi', 'product.fotoProduk')->where('user_id', $id);
    }
}
