<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubVariasiModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function variasi()
    {
        return $this->belongsTo(VariasiModel::class, 'variasi_id');
    }
    public static function showData($id = null) {
        if ($id) {
            return SubVariasiModel::with('variasi')->find($id)->latest()->get();
        }
        return SubVariasiModel::latest()->get();
    }

    public static function tambahData($data) {
        return SubVariasiModel::create($data);
    }

    public static function TambahDataArray(array $variasi)
    {
        foreach ($variasi as $item) {
            self::create([
                'variasi_id'    => $item['variasi_id'],
                'nama'          => $item['nama'] ?? 'single-variant',
                'harga_jual'    => $item['harga_jual'] ?? 0,
                'harga_beli'    => $item['harga_beli'] ?? 0,
                'stok'          => $item['stok'] ?? 0
            ]);
        }
    }
}
