<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class PromoController extends Controller
{
    public function index()
    {
        return view('user.promo.index');
    }
}
