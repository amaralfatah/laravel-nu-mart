<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VariasiModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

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
