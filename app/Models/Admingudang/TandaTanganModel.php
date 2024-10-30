<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TandaTanganModel extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ["nama", "foto_tanda_tangan"];
}
