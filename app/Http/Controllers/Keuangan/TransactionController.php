<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create()
    {
        return view('keuangan.transactions.create');
    }

    public function store(Request $request)
    {
        // todo : store data
    }
}
