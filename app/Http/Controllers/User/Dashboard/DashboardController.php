<?php

namespace App\Http\Controllers\User\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\CartController;

class DashboardController extends Controller
{
    public function index()
    {
        $this->storeLastRoute();
        return view('user.index');
    }

    public function storeLastRoute()
    {
        app(CartController::class)->storeLastRoute();
    }
}
