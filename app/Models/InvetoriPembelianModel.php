<?php

namespace App\Models;

use App\Models\Admingudang\InventoriProdukPembelianModel;
use App\Models\Admingudang\ProdukModel;
use App\Models\Pengaturan\TokoModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvetoriPembelianModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inventoriProduk()
    {
        return $this->hasMany(InventoriProdukPembelianModel::class, 'inventori_pembelian_id');
    }

    public function produk()
    {
        return $this->hasManyThrough(
            ProdukModel::class,
            InventoriProdukPembelianModel::class,
            'inventori_pembelian_id',
            'id',
            'id',
            'produk_id'
        );
    }
}
