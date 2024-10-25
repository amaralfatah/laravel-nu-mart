<?php

namespace App\Services;

use App\Models\Admingudang\FotoProdukModel;
use App\Models\Admingudang\ProdukModel;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\Admingudang\VariasiModel;
use Illuminate\Support\Facades\Request;

class AdminGudangServices
{
    function singleVariant($data)
    {
        $outerGroup = $data['outer-group'];

        foreach ($outerGroup[0]['inner-group'] as $index => $subVarian) {
            $outerGroup[0]['inner-group'][$index] = [
                'nama' => $subVarian['nama_sub_varian'],
                'harga_jual' => $data["selling_price_variant_$index"],
                'harga_beli' => $data["purchase_price_variant_$index"],
                'stok' => $data["stock_variant_$index"],
            ];
        }

        return [
            [
                'nama' => $outerGroup[0]['nama_varian'],
                'inner-group' => $outerGroup[0]['inner-group'],
            ],
        ];
    }


<<<<<<< HEAD
    public function multipleVariant($data)
    {
        // Mengambil input dari request
=======
    public function multipleVariant($data) {
>>>>>>> eb45382ca942936c85a81a585c7e690f98b82bd5
        $data = $data;
        $outerGroup = $data['outer-group'];

        $result = [];
        foreach ($outerGroup[0]['inner-group'] as $indexWarna => $subVarianWarna) {
            $namaSubVarianWarna = $subVarianWarna['nama_sub_varian'];
            $subVarianUkuranArray = [];
            foreach ($outerGroup[1]['inner-group'] as $indexUkuran => $subVarianUkuran) {
                $namaSubVarianUkuran = $subVarianUkuran['nama_sub_varian'];
                $subVarianUkuranArray[] = [
                    'nama' => $namaSubVarianUkuran,
                    'harga_jual' => $data["selling_price_variant_{$indexWarna}_{$indexUkuran}"],
                    'harga_beli' => $data["purchase_price_variant_{$indexWarna}_{$indexUkuran}"],
                    'stok' => $data["stock_variant_{$indexWarna}_{$indexUkuran}"]
                ];
            }

            $result[] = [
                'nama' => $namaSubVarianWarna,
                'inner-group' => $subVarianUkuranArray
            ];
        }

        return $result;
    }

<<<<<<< HEAD

    public function storeProduk($produk, $foto_produk, $variasi, $subVariasi)
    {
=======
    public function storeProduk($produk, $foto_produk, $variasi, $subVariasi) {
>>>>>>> eb45382ca942936c85a81a585c7e690f98b82bd5
        $produk                     = ProdukModel::tambahData($produk);
        $foto_produk['produk_id']   = $produk->id;

        $variasi['produk_id']       = $produk->id;
        $variasi = VariasiModel::tambahData($variasi);

        $subVariasiData = [];
        foreach ($subVariasi as $data) {
            $subVariasiData[] = [
                'variasi_id' => $variasi->id,
                'nama'       => $data['nama'] ?? 'single-variant',
                'harga_beli' => $data['harga_beli'] ?? 0,
                'harga_jual' => $data['harga_jual'] ?? 0,
                'stok'       => $data['stok'] ?? 0
            ];
        }

        SubVariasiModel::TambahDataArray($subVariasiData);
        FotoProdukModel::tambahData($foto_produk);

        return true;
    }
<<<<<<< HEAD
=======

    public function JsonUpdate($varian_id, $subVarian_id, $data) {
        try {
            if (VariasiModel::find($varian_id)->update(['nama' => $data['nama_varian']])) {
                SubVariasiModel::find($subVarian_id)->update([
                    'nama'          => $data['nama_sub_varian'],
                    'harga_jual'    => $data['harga_jual'],
                    'harga_beli'    => $data['harga_beli'],
                    'stok'          => $data['stok'],
                ]);
                return response()->json(['success' => true, 'message' => 'Data Berhasil diupdate!'], 200);
            };
            return response()->json(['success' => false, 'message' => 'Data gagal diupdate!'], 500);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

>>>>>>> eb45382ca942936c85a81a585c7e690f98b82bd5
}
