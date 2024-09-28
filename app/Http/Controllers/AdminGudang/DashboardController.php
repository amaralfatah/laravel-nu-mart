<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $bestSelling = collect([
            [
                'id' => 1,
                'imgProduct' => '1.png',
                'nameProduct' => 'Meja Gaming',
                'supplier' => 'Asep Saepulloh',
                'imgProfile' => '5.png',
                'sold' => 230
            ],
            [
                'id' => 2,
                'imgProduct' => '6.png',
                'nameProduct' => 'Macbook M3',
                'supplier' => 'Sinta',
                'imgProfile' => '7.png',
                'sold' => 100
            ],
            [
                'id' => 3,
                'imgProduct' => '1.png',
                'nameProduct' => 'Motor NMax',
                'supplier' => 'Lesti',
                'imgProfile' => '5.png',
                'sold' => 114
            ],
            [
                'id' => 4,
                'imgProduct' => '6.png',
                'nameProduct' => 'Kursi Gaming',
                'supplier' => 'Zikri',
                'imgProfile' => '7.png',
                'sold' => 200
            ],
            [
                'id' => 5,
                'imgProduct' => '6.png',
                'nameProduct' => 'Monitor',
                'supplier' => 'Kiky',
                'imgProfile' => '1.png',
                'sold' => 150
            ],

        ])->map(function ($item) {
            return (object) $item;  // Mengubah setiap item menjadi objek
        })->sortByDesc('sold');;

        return view('admin-gudang.dashboard', ['bestSellings' => $bestSelling]);
    }
}
