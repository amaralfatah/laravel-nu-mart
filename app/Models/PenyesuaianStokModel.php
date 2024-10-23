<?php

namespace App\Models;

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
}
