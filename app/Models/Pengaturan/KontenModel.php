<?php

namespace App\Models\Pengaturan;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontenModel extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'konten';
    protected $guarded = [];

    public function showData($id = null) {
        if ($id) {
            return KontenModel::where('id', $id)->first();
        }
        return KontenModel::latest()->get();
    }

    public function tambahData($data) {
        return KontenModel::create($data);
    }

    public function updateData($id, $data) {
        return KontenModel::where('id', $id)->update($data);
    }

    public function deleteData($id) {
        return KontenModel::where('id', $id)->delete();
    }
}