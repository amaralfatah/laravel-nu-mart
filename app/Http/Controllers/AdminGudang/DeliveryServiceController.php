<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\DeliveryService;
use Illuminate\Http\Request;

class DeliveryServiceController extends Controller
{
    public function index()
    {
        $deliveryServices = DeliveryService::all();
        return view('admin-gudang.delivery-service.index', compact('deliveryServices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        DeliveryService::create($request->all());
        return redirect()->route('jasa-pengiriman.index')
            ->with('success', 'Jasa Pengiriman berhasil ditambahkan.');
    }

    public function update(Request $request, DeliveryService $deliveryService)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $deliveryService->update($request->all());
        return redirect()->route('jasa-pengiriman.index')
            ->with('success', 'Jasa Pengiriman berhasil diperbarui.');
    }

    public function destroy(DeliveryService $deliveryService)
    {
        $deliveryService->delete();
        return redirect()->route('jasa-pengiriman.index')
            ->with('success', 'Jasa Pengiriman berhasil dihapus.');
    }
}
