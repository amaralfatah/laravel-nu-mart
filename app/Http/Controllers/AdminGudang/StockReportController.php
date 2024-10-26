<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\ProdukModel;
use App\Models\PenyesuaianStokModel;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockReports = ProdukModel::with('variasi.subVariasi', 'koleksi', 'fotoProduk', 'user')->get();
        // dd($stockReports);

        return view('admin-gudang.stock-report.index', [
            'stockReports' => $stockReports
        ]);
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
        $historyPerubahan = PenyesuaianStokModel::with('produk', 'variasi')->where('produk_id', $id)->latest()->get();
        // dd($historyPerubahan);
        return view('admin-gudang.stock-report.show', [
            'historyPerubahan' => $historyPerubahan
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
