<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $lastRoute = Session::get('last_route_checkout', 'user.dashboard');
        $this->storeLastRouteAddress();

        return view('user.checkout.index', compact('lastRoute'));
    }

    public function storeLastRoute()
    {
        // Simpan nama route saat ini ke dalam session jika sesuai
        $currentRouteName = Route::currentRouteName();
        if (in_array($currentRouteName, ['user.carts', 'user.products.show'])) {
            Session::put('last_route_checkout', $currentRouteName);
        }
    }

    public function storeLastRouteAddress()
    {
        // Simpan route terakhir
        app(AddressController::class)->storeLastRoute();
    }
}