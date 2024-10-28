<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VariasiModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function subVariasi() {
        return $this->hasMany(SubVariasiModel::class, 'variasi_id');
    }

    public function produk() {
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }

    public static function TambahDataArray(array $variasi)
    {
        foreach ($variasi as $item) {
            self::create([
                'harga_jual'    => $item['harga_jual'],
                'harga_beli'    => $item['harga_beli'],
                'stok'          => $item['stok'],
                'varian'        => $item['varian'],
                'sub_varian'    => $item['sub_varian'],
                'produk_id'     => $item['produk_id'],
            ]);
        }
    }

    public static function tambahData($data) {
        return VariasiModel::create($data);
    }
}
