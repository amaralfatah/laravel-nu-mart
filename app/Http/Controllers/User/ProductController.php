<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\ProdukModel;

class ProductController extends Controller
{

    public function show($data)
    {
        $this->storeLastRouteCart();
        $this->storeLastRouteCheckout();

        return view('user.product.show', [
            'data'  => ProdukModel::showDataBySlug($data)
        ]);
    }

    public function storeLastRouteCart()
    {
        // Simpan route terakhir
        app(CartController::class)->storeLastRoute();
    }

    public function storeLastRouteCheckout()
    {
        // Simpan route terakhir
        app(CheckoutController::class)->storeLastRoute();
    }
}
