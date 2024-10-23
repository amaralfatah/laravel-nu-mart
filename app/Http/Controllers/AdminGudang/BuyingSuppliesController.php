<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\KoleksiModel;
use App\Models\ProdukModel;
use App\Models\User;
use App\Services\AdminGudangServices;
use Illuminate\Http\Request;

class BuyingSuppliesController extends Controller
{
    protected $adminGudang;
    public function __construct(AdminGudangServices $adminGudang)
    {
        $this->adminGudang = $adminGudang;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin-gudang.buying-supplies.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = User::where('role', 'supplier')->get();
        return view('admin-gudang.buying-supplies.create', [
            'suppliers' => $suppliers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        dd($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('admin-gudang.buying-supplies.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin-gudang.buying-supplies.edit');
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

    public function invoice(string $id)
    {
        return view('admin-gudang.buying-supplies.invoice');
    }

    public function getProductBySupplier($id)
    {
        $products = ProdukModel::where('user_id', $id)->get();
        // Return response sebagai JSON
        return response()->json($products);
    }
}
