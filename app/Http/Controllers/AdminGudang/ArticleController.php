<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function get()
    {
        return view('admin-gudang.articles.index');
    }

    // TAMBAH
    public function create() {
        return view('admin-gudang.articles.create');
    }

    public function post() {
        //
    }
    // END TAMBAH

    // EDIT
    public function edit() {
        return view('admin-gudang.articles.edit');
    }

    public function update() {
        //
    }
    // END EDIT

    public function show() {
        return view('admin-gudang.articles.show');
    }

    public function delete() {
        //
    }

}
