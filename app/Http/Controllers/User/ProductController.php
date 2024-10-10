<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        return view('user.promo.index');
    }

    public function show()
    {
        return view('user.product.detail');
    }
}
