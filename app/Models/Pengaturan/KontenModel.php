<?php

namespace App\Models\Pengaturan;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontenModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function showData($id = null) {
        if ($id) {
            return KontenModel::find($id)->latest()->get();
        }

        return KontenModel::latest()->get();
    }

    public function tambahData($data) {
        return KontenModel::create($data);
    }

    public function updateData($id, $data) {
        return KontenModel::find($id)->update($data);
    }

    public function deleteData($id) {
        return KontenModel::find($id)->delete();
    }

}
