<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan\TokoModel;
use App\Models\User\OrderModel;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function get()
    {
        return view('kasir.orders.index', [
            'orders' => OrderModel::showByID(),
            'toko' => TokoModel::all()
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
    public function show($id)
    {
        return view('kasir.orders.show', [
            'data' => OrderModel::showByID($id),
            'toko' => TokoModel::all()
        ]);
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
    public function update(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                'order_id' => 'required|exists:order_models,id',
                'status' => 'required|in:dikemas,dikirim,selesai'
            ]);
            if (OrderModel::find($request->order_id)->update(['status' => $request->status])) {
                return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function resi($id)
    {
        return view('kasir.orders.print-resi', [
            'data' => OrderModel::showByID($id),
            'toko' => TokoModel::all()
        ]);
    }
}
