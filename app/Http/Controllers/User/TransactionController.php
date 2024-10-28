<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User\OrderModel;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('user.transaction.index', [
            'data' => OrderModel::showByidUser(Auth::user()->id)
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
    public function edit(Request $request, $id)
    {
        try {
            OrderModel::find($id)->update($request);
            return response()->json(['success' => true, 'message' => 'Success', 'data' => $request->all()], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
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


    public function trackOrder()
    {
        return view('user.transaction.track-order');
    }

    public function returnOrder()
    {
        return view('user.transaction.return-order');
    }

    public function returnOrderDetail()
    {
        return view('user.transaction.return-order-detail');
    }

    public function orderDetail()
    {
        return view('user.transaction.order-detail');
    }
}
