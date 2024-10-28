<?php

namespace App\Models\User;

use App\Models\Admingudang\SubVariasiModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function subVarian() {
        return $this->belongsTo(SubVariasiModel::class, 'subvariant_id');
    }
}
