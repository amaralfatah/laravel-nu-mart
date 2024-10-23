<?php

namespace App\Services;

use App\Models\FotoProdukModel;
use App\Models\ProdukModel;
use App\Models\VariasiModel;
use Illuminate\Http\Request;

class AdminGudangServices
{
    function getPriceAndStockData($request, $outerIndex, $innerIndex = null)
    {
        // Handle fetching price, purchase price, and stock dynamically
        return [
            'harga_jual'    => $request->input("selling_price_variant_{$outerIndex}_{$innerIndex}"),
            'harga_beli'    => $request->input("purchase_price_variant_{$outerIndex}_{$innerIndex}"),
            'stok'          => $request->input("stock_variant_{$outerIndex}_{$innerIndex}")
        ];
    }

    function processVariants($request, $produkID)
    {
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

    public function storeProduk($foto_produk, $variasi, $produkID)
    {
        $foto_produk['produk_id'] = $produkID->id;
        FotoProdukModel::tambahData($foto_produk);
        VariasiModel::TambahDataArray($variasi);
        return true;
    }

    public function getProductsBySupplier($userId)
    {
        $products = ProdukModel::where('user_id', $userId)->get();
        return $products;
    }
}
