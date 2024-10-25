<?php

namespace App\Models\Admingudang;

use App\Models\PenyesuaianStokModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukModel extends Model
{
    use HasFactory, HasUuids;
    protected $guarded = [];

    public function variasi()
    {
        return $this->hasMany(VariasiModel::class, 'produk_id');
    }

    public function koleksi()
    {
        return $this->belongsTo(KoleksiModel::class);
    }

    public function fotoProduk()
    {
        return $this->hasMany(FotoProdukModel::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public static function showData($id = null)
    {
        if ($id) {
            return ProdukModel::with('variasi.subVariasi', 'koleksi', 'fotoProduk', 'user')->find($id);
        }
<<<<<<< HEAD
        return ProdukModel::with(['variasi', 'koleksi', 'fotoProduk', 'user'])->latest()->get();
    }

    public static function tambahData($data)
    {
=======
        return ProdukModel::with(['variasi.subVariasi', 'koleksi', 'fotoProduk', 'user'])->latest()->get();

    }

    public static function showDataBySlug($slug) {
        return ProdukModel::with('variasi.subVariasi', 'koleksi', 'fotoProduk', 'user')->where('slug', $slug)->latest()->get();
    }

    public static function tambahData($data) {
>>>>>>> eb45382ca942936c85a81a585c7e690f98b82bd5
        return ProdukModel::create($data);
    }

    public static function hapusData($id)
    {
        $produk = ProdukModel::with('fotoProduk')->find($id);
        if ($produk->fotoProduk) {
            foreach ($produk->fotoProduk as $fotoProduk) {
                unlink(public_path('fotoproduk') . '/' . $fotoProduk->nama);
            }
        }
        return $produk->delete();
    }

    public static function editData($data, $id)
    {
        return ProdukModel::find($id)->update($data);
    }

    public function penyesuaianStok()
    {
        return $this->hasMany(PenyesuaianStokModel::class, 'produk_id');
    }
}
