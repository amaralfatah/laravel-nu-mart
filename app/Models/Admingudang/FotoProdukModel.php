<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoProdukModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public static function tambahData($data) {
        return FotoProdukModel::create($data);
    }

    public static function updateData($id, $data) {
        return FotoProdukModel::where('produk_id', $id)->update($data);
    }
}
