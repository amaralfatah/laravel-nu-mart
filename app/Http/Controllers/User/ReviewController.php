<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    public function index()
    {
        return view('user.review.buyer-review');
    }
}
