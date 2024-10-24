<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\ProdukModel;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function get() {
        return view('kasir.cashier.index');
    }

    // JSON DATA
    public function produk($id) {
        return response()->json(ProdukModel::showData($id), 200);
    }
}
