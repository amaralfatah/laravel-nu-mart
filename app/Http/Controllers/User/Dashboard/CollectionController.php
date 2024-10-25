<?php

namespace App\Http\Controllers\User\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\KoleksiModel;

class CollectionController extends Controller
{
    public function index($slug)
    {
        return view('user.collection.index', [
            'data' => KoleksiModel::showDataBySlug($slug)
        ]);
    }
}
