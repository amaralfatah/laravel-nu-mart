<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekeningModel extends Model
{
    use HasFactory;

    protected $table = 'rekening_models';

    protected $primaryKey = 'id';

    public $incrementing = false;
    protected $keyType = 'uuid';

    protected $fillable = [
        'id',
        'toko_id', // Tambahkan toko_id ke dalam fillable
        'bank',
        'nomor_rekening',
        'atas_nama',
        'created_at',
        'updated_at',
    ];

    // Definisikan relasi ke toko
    public function toko()
    {
        return $this->belongsTo(TokoModel::class, 'toko_id', 'id'); // Menggunakan belongsTo karena rekening mengacu pada satu toko
    }
}