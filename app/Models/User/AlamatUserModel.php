<?php

namespace App\Models\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlamatUserModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];


    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public static function tambahData($data) {
        return AlamatUserModel::create($data);
    }

    public static function showData($id = null) {
        if ($id) {
            return AlamatUserModel::with('user')->where('user_id', $id)->latest()->get();
        }
        return AlamatUserModel::with('User')->latest()->get();
    }
}
