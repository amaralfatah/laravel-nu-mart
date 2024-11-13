<?php

namespace App\Services;

use App\Models\User\OrderModel;
use App\Models\User\OrderItemModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function generateInvoice($type)
    {
        try {
            $datePart = Carbon::now()->format('dmY');
            $orderCount = OrderModel::count() + 1;
            return "INV/{$type}/{$datePart}/" . str_pad($orderCount, 4, "0", STR_PAD_LEFT);
        } catch (\Exception $e) {
            Log::error('Error generating invoice:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function postCheckout($order, $orderItems)
    {
        try {
            DB::beginTransaction();

            // Create order
            $createdOrder = OrderModel::create($order);

            // Create order items
            foreach ($orderItems as $item) {
                $item['order_id'] = $createdOrder->id;
                OrderItemModel::create($item);
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Transaksi Berhasil',
                'data' => [
                    'order_id' => $createdOrder->id,
                    'invoice' => $createdOrder->invoice,
                    "payment_method" => $createdOrder->payment_method
                ]
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in postCheckout:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order' => $order,
                'orderItems' => $orderItems
            ]);
            throw $e;
        }
    }
}
