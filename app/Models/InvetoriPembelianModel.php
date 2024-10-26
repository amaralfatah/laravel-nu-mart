<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvetoriPembelianModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function produk()
    {
        return $this->hasMany(ProdukModel::class, 'produk_id');
    }

    // pemasok
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
