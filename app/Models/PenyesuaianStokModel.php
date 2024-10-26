<?php

namespace App\Models;

use App\Models\Admingudang\FotoProdukModel;
use App\Models\Admingudang\ProdukModel;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\Admingudang\VariasiModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenyesuaianStokModel extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    public function supplier()
    {
        return $this->hasMany(User::class);
    }

    public function produk()
    {
        // Tentukan foreign key yang benar
        return $this->belongsTo(ProdukModel::class, 'produk_id');
    }

    public function variasi()
    {
        // Tentukan foreign key yang benar
        return $this->belongsTo(VariasiModel::class, 'varian_id');
    }
    public function subvariasi()
    {
        // Tentukan foreign key yang benar
        return $this->belongsTo(SubVariasiModel::class, 'sub_varian_id');
    }

    public function fotoProduk()
    {
        return $this->hasMany(FotoProdukModel::class, 'produk_id', 'produk_id');
    }
}
