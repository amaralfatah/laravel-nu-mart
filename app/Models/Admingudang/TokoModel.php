<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TokoModel extends Model
{
    use HasFactory;

    protected $table = 'toko_models';

    protected $primaryKey = 'id';

    public $incrementing = false;
    protected $keyType = 'uuid';

    protected $fillable = [
        'id',
        'rekening_id',
        'nama',
        'email',
        'hp',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'alamat',
        'toko_libur',
        'created_at',
        'updated_at',
    ];

    public function rekening()
    {
        return $this->belongsTo(RekeningModel::class, 'rekening_id', 'id');
    }
}