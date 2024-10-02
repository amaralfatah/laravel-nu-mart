<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // collection dummy
        $collections = collect([
            [
                'id' => 1,
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'image' => 'avatars/1.png',
                'total_product' => 100,
            ],
            [
                'id' => 2,
                'name' => 'Pakaian Pria',
                'slug' => 'pakaian-pria',
                'image' => 'avatars/5.png',
                'total_product' => 22,
            ],
            [
                'id' => 3,
                'name' => 'Pakaian Wanita',
                'slug' => 'pakaian-wanita',
                'image' => 'avatars/6.png',
                'total_product' => 450,
            ],
            [
                'id' => 4,
                'name' => 'Peralatan dapur',
                'slug' => 'peralatan-dapur',
                'image' => 'avatars/7.png',
                'total_product' => 230,
            ],
        ]);
        return view('admin-gudang.collection.index', [
            'collections' => $collections
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
