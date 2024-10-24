<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function product() {
        return $this->hasMany(ProdukModel::class, 'koleksi_id');
    }

    public static function showData($id = null) {
        if ($id) {
            return KoleksiModel::with('product')->find($id);
        }
        return KoleksiModel::with('product')->latest()->get();
    }

    public static function tambahData($data) {
        return KoleksiModel::create($data);
    }

    public static function editData($data, $id) {
        return KoleksiModel::find($id)->update($data);
    }

    public static function hapusData($id) {
        return KoleksiModel::find($id)->delete();
    }
}
