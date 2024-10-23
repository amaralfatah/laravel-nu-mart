<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TokoModel extends Model
{
    use HasFactory;

    protected $table = 'toko_models';

    protected $primaryKey = 'id';

    public $incrementing = false;
    protected $keyType = 'uuid';

    protected $fillable = [
        'id',
        'nama',
        'email',
        'hp',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'alamat',
        'avatar',  // Tambahkan avatar ke dalam fillable
        'toko_libur',
        'created_at',
        'updated_at',
    ];

    // Definisikan relasi ke rekening
    public function rekening()
    {
        return $this->hasMany(RekeningModel::class, 'toko_id', 'id'); // Menggunakan hasMany karena satu toko bisa memiliki banyak rekening
    }

    // Accessor untuk mendapatkan URL avatar
    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? Storage::url($this->avatar) : asset('default-avatar.png');
    }
}