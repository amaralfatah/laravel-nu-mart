<?php

namespace App\Services;

use App\Models\FotoProdukModel;
use App\Models\ProdukModel;
use App\Models\SubVariasiModel;
use App\Models\VariasiModel;
use RealRashid\SweetAlert\Facades\Alert;

class AdminGudangServices
{
    function getPriceAndStockData($request, $outerIndex, $innerIndex = null) {
        // Handle fetching price, purchase price, and stock dynamically
        return [
            'harga_jual'    => $request->input("selling_price_variant_{$outerIndex}_{$innerIndex}"),
            'harga_beli'    => $request->input("purchase_price_variant_{$outerIndex}_{$innerIndex}"),
            'stok'          => $request->input("stock_variant_{$outerIndex}_{$innerIndex}")
        ];
    }

    function processVariants($request, $produkID) {
        $data = [];
        $outerGroup = $request->input('outer-group');

        foreach ($outerGroup as $outerIndex => $variant) {
            $namaVarian = $variant['nama_varian'];
            $innerGroup = $variant['inner-group'];
            $defaultPriceAndStock = $this->getPriceAndStockData($request, 0, 0);

            foreach ($innerGroup as $innerIndex => $inner) {
                $namaSubVarian = $inner['nama_sub_varian'];

                if ($outerIndex == 0 && $innerIndex == 0) {
                    $priceAndStock = $defaultPriceAndStock;
                } else {
                    $priceAndStock = $this->getPriceAndStockData($request, $outerIndex, $innerIndex) ?? $defaultPriceAndStock;
                }

                $data[] = array_merge($priceAndStock, [
                    'varian'        => $namaVarian,
                    'sub_varian'    => $namaSubVarian,
                    'produk_id'     => $produkID->id
                ]);
            }
        }
        return $data;
    }

    public function storeProduk($produk, $foto_produk, $variasi, $subVariasi) {
        $produk                     = ProdukModel::tambahData($produk);
        $foto_produk['produk_id']   = $produk->id;

        $variasi['produk_id']       = $produk->id;
        $variasi = VariasiModel::tambahData($variasi);

        $subVariasiData = [];
        foreach ($subVariasi as $data) {
            $subVariasiData[] = [
                'variasi_id' => $variasi->id,
                'harga_beli' => $data['harga_beli'],
                'harga_jual' => $data['harga_jual'],
                'stok'       => $data['stok']
            ];
        }

        SubVariasiModel::TambahDataArray($subVariasiData);
        FotoProdukModel::tambahData($foto_produk);

        return true;
    }

}
