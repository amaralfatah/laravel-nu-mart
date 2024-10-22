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
        'bank',
        'nomor_rekening',
        'atas_nama',
        'created_at',
        'updated_at',
    ];

    public function toko()
    {
        return $this->hasOne(TokoModel::class, 'rekening_id', 'id');
    }
}