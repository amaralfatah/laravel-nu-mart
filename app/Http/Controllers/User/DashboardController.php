<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $this->storeLastRoute();

        return view('user.index');
    }

    public function storeLastRoute()
    {
        // Simpan route terakhir
        app(CartController::class)->storeLastRoute();
    }
}