<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        // return view('user.promo.index');
    }

    public function show()
    {
        $this->storeLastRouteCart();
        $this->storeLastRouteCheckout();

        return view('user.product.show');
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