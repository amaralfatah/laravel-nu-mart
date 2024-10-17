<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingStoreController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin-gudang.store.edit');
    }

    public function update(Request $request)
    {
        // return redirect('/admin-gudang/dashboard');
    }
}
