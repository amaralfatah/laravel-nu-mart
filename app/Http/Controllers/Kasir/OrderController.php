<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User\OrderModel;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function get()
    {
        $orders = OrderModel::all();
        return view('kasir.orders.index', compact('orders'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kasir.orders.index');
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
        return view('kasir.orders.show');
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

            // Find and update the order
            $order = OrderModel::findOrFail($request->order_id);
            $order->status = $request->status;
            $order->save();

            return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengubah status pesanan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function resi(string $id)
    {
        return view('kasir.orders.print-resi');
    }
}
