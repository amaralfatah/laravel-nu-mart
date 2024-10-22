<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingStoreController extends Controller
{
    public function get() {
        return view('admin-gudang.store.edit');
    }

    public function post(Request $request) {
        //
    }

    public function put(Request $request) {
        //
    }
}
