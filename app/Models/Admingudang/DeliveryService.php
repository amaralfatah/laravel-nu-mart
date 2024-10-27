<?php

namespace App\Models\Admingudang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryService extends Model
{
    use HasFactory;

    protected $table = 'jasa_pengirimans'; // Specify the table name
    protected $fillable = ['nama'];
}
