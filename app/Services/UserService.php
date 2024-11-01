<?php

namespace App\Services;

use App\Models\User;
use App\Models\User\OrderItemModel;
use App\Models\User\OrderModel;
use Carbon\Carbon;

class UserService
{
    public function postCheckout($order, $orderItem)
    {
        try {
            $order = OrderModel::create($order);
            $orderItem['order_id'] = $order->id;
            OrderItemModel::create($orderItem);
            return response()->json(['success' => true, 'message' => 'Transaksi Berhasil'], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false,'message' => $th->getMessage(),], 500);
        }

    }

    public function generateInvoice($type) {
        $order = new OrderModel();
        $orderType = $type;
        $datePart = Carbon::now()->format('dmY');
        $orderCount = $order->count() + 1;

        $invoiceNumber = "INV/{$orderType}/{$datePart}/" . str_pad($orderCount, 4, "0", STR_PAD_LEFT);

        return $invoiceNumber;
    }
}
