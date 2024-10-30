<?php

namespace App\Models\Admingudang;

use App\Models\InvetoriPembelianModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoriProdukPembelianModel extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    public function pembelian()
    {
        return $this->belongsTo(InvetoriPembelianModel::class, 'inventori_pembelian_id');
    }

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }

    public function varian()
    {
        return $this->belongsTo(VariasiModel::class, 'varian_id');
    }

    public function subvarian()
    {
        return $this->belongsTo(SubVariasiModel::class, 'sub_varian_id');
    }
}
