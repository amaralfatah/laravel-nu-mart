<?php

namespace App\Http\Controllers\Pemasok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        $bestSelling = collect([
            [
                'id' => 1,
                'imgProduct' => '1.png',
                'nameProduct' => 'Meja Gaming',
                'supplier' => 'Asep Saepulloh',
                'imgProfile' => '5.png',
                'collection' => 'Elektronik',
                'sold' => 230
            ],
            [
                'id' => 2,
                'imgProduct' => '6.png',
                'nameProduct' => 'Macbook M3',
                'supplier' => 'Sinta',
                'imgProfile' => '7.png',
                'collection' => 'Peralatan Rumah',
                'sold' => 100
            ],
            [
                'id' => 3,
                'imgProduct' => '1.png',
                'nameProduct' => 'Motor NMax',
                'supplier' => 'Lesti',
                'imgProfile' => '5.png',
                'collection' => 'Elektronik',
                'sold' => 114
            ],
            [
                'id' => 4,
                'imgProduct' => '6.png',
                'nameProduct' => 'Kursi Gaming',
                'supplier' => 'Zikri',
                'imgProfile' => '7.png',
                'collection' => 'Otomotif',
                'sold' => 200
            ],
            [
                'id' => 5,
                'imgProduct' => '6.png',
                'nameProduct' => 'Monitor',
                'supplier' => 'Kiky',
                'imgProfile' => '1.png',
                'collection' => 'Elektronik',
                'sold' => 150
            ],
        ])->map(function ($item) {
            return (object) $item;  // Mengubah setiap item menjadi objek
        })->sortByDesc('sold');;

        return view('pemasok.dashboard', ['bestSellings' => $bestSelling]);
    }

    // withdraw
    public function withdraw(Request $request)
    {
        //todo : store withdraw
    }
}
