<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $lastRoute = Session::get('last_route_cart', 'user.dashboard');
        $this->storeLastRouteCheckout();

        return view('user.cart.index', compact('lastRoute'));
    }

    public function storeLastRoute()
    {
        // Simpan nama route saat ini ke dalam session jika sesuai
        $currentRouteName = Route::currentRouteName();
        if (in_array($currentRouteName, ['user.dashboard', 'user.accounts', 'user.products.show'])) {
            Session::put('last_route_cart', $currentRouteName);
        }
    }

    public function tes(Request $request) {
        dd($request->all());
    }

    public function storeLastRouteCheckout()
    {
        app(CheckoutController::class)->storeLastRoute();
    }
}
