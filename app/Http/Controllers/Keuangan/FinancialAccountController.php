<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FinancialAccountController extends Controller
{
    public function index()
    {
        return view('keuangan.financial-account.index');
    }
}
