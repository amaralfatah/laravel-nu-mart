<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TokoModel extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    // Definisikan relasi ke rekening
    public function rekening()
    {
        return $this->hasMany(RekeningModel::class, 'toko_id', 'id');
    }

    // Accessor untuk mendapatkan URL avatar
    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? Storage::url($this->avatar) : asset('default-avatar.png');
    }

}
