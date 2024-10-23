<?php

namespace App\Services;

use App\Models\Admingudang\FotoProdukModel;
use App\Models\Admingudang\ProdukModel;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\Admingudang\VariasiModel;

class AdminGudangServices
{
<<<<<<< HEAD
    function getPriceAndStockData($request, $outerIndex, $innerIndex = null)
    {
        // Handle fetching price, purchase price, and stock dynamically
=======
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

>>>>>>> 027400f7d58640d61b0fb44726f5b359b8d23201
        return [
            [
                'nama' => $outerGroup[0]['nama_varian'],
                'inner-group' => $outerGroup[0]['inner-group'],
            ],
        ];
    }

<<<<<<< HEAD
    function processVariants($request, $produkID)
    {
        $data = [];
        $outerGroup = $request->input('outer-group');
=======
>>>>>>> 027400f7d58640d61b0fb44726f5b359b8d23201

    public function multipleVariant($data) {
        // Mengambil input dari request
        $data = $data;

        // Ambil outer-group
        $outerGroup = $data['outer-group'];

        // Hasil akhir untuk menampung varian dengan sub-varian gabungan
        $result = [];

        // Loop untuk outer-group pertama (contoh: 'Warna')
        foreach ($outerGroup[0]['inner-group'] as $indexWarna => $subVarianWarna) {
            // Ambil nama sub-varian warna
            $namaSubVarianWarna = $subVarianWarna['nama_sub_varian'];

            // Array untuk menampung sub-varian ukuran
            $subVarianUkuranArray = [];

            // Loop untuk outer-group kedua (contoh: 'Ukuran')
            foreach ($outerGroup[1]['inner-group'] as $indexUkuran => $subVarianUkuran) {
                // Ambil nama sub-varian ukuran
                $namaSubVarianUkuran = $subVarianUkuran['nama_sub_varian'];

                // Menyusun array sub-varian ukuran dengan harga dan stok
                $subVarianUkuranArray[] = [
                    'nama' => $namaSubVarianUkuran,
                    'harga_jual' => $data["selling_price_variant_{$indexWarna}_{$indexUkuran}"],
                    'harga_beli' => $data["purchase_price_variant_{$indexWarna}_{$indexUkuran}"],
                    'stok' => $data["stock_variant_{$indexWarna}_{$indexUkuran}"]
                ];
            }

            // Menyusun array untuk sub-varian warna dengan ukuran
            $result[] = [
                'nama' => $namaSubVarianWarna,
                'inner-group' => $subVarianUkuranArray
            ];
        }

        // Menampilkan hasil data yang sudah dimodifikasi
        return $result;
    }

<<<<<<< HEAD
    public function storeProduk($foto_produk, $variasi, $produkID)
    {
        $foto_produk['produk_id'] = $produkID->id;
=======

    public function storeProduk($produk, $foto_produk, $variasi, $subVariasi) {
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
>>>>>>> 027400f7d58640d61b0fb44726f5b359b8d23201
        FotoProdukModel::tambahData($foto_produk);

        return true;
    }

<<<<<<< HEAD
    public function getProductsBySupplier($userId)
    {
        $products = ProdukModel::where('user_id', $userId)->get();
        return $products;
    }
=======
>>>>>>> 027400f7d58640d61b0fb44726f5b359b8d23201
}
