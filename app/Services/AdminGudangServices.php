<?php

namespace App\Services;

use App\Models\FotoProdukModel;
use App\Models\ProdukModel;
use App\Models\VariasiModel;
use Illuminate\Http\Request;

class AdminGudangServices
{
    function getPriceAndStockData($request, $outerIndex, $innerIndex = null) {
        // Handle fetching price, purchase price, and stock dynamically
        return [
            'selling_price' => $request->input("selling_price_variant_{$outerIndex}_{$innerIndex}"),
            'purchase_price' => $request->input("purchase_price_variant_{$outerIndex}_{$innerIndex}"),
            'stock' => $request->input("stock_variant_{$outerIndex}_{$innerIndex}")
        ];
    }

    function processVariants($request) {
        $data = [];
        $outerGroup = $request->input('outer-group');

        foreach ($outerGroup as $outerIndex => $variant) {
            $namaVarian = $variant['nama_varian'];
            $innerGroup = $variant['inner-group'];

            // Ambil harga dari selling_price_variant_0_0 sebagai default
            $defaultPriceAndStock = $this->getPriceAndStockData($request, 0, 0);

            foreach ($innerGroup as $innerIndex => $inner) {
                $namaSubVarian = $inner['nama_sub_varian'];

                // Jika outerIndex == 0 dan innerIndex == 0, ambil harga dan stok dari selling_price_variant_0_0
                if ($outerIndex == 0 && $innerIndex == 0) {
                    $priceAndStock = $defaultPriceAndStock;
                } else {
                    // Untuk inner-group lain, tetap gunakan default selling_price_variant_0_0 jika tidak ada harga yang diberikan
                    $priceAndStock = $this->getPriceAndStockData($request, $outerIndex, $innerIndex) ?? $defaultPriceAndStock;
                }

                // Simpan data ke array
                $data[] = array_merge($priceAndStock, [
                    'varian' => $namaVarian,
                    'nama_sub_varian' => $namaSubVarian
                ]);
            }
        }

        return $data;
    }


    public function storeProduk($produk, $foto_produk, $variasi) {
        $produkID                   = ProdukModel::tambahData($produk);
        $foto_produk['produk_id']   = $produkID;
        $variasi['produk_id']       = $produkID;
        FotoProdukModel::tambahData($foto_produk);
        VariasiModel::tambahData($variasi);
    }
}
