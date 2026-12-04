<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:50'],
        ]);

        $order = Order::query()
            ->select([
                'id',
                'order_number',
                'customer_name',
                'booking_slot_id',
                'fulfillment_type',
                'schedule_type',
                'status',
                'payment_method',
                'payment_status',
                'subtotal',
                'delivery_fee',
                'total_amount',
                'created_at',
            ])
            ->with([
                'items:id,order_id,product_name,unit_price,unit,quantity,subtotal',
                'bookingSlot:id,slot_date,start_time,end_time,fulfillment_type',
                'statusHistories:id,order_id,old_status,new_status,created_at',
            ])
            ->where('order_number', $validated['order_number'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan. Periksa kembali nomor pesanan Anda.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil ditemukan.',
            'data' => [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'fulfillment_type' => $order->fulfillment_type,
                'schedule_type' => $order->schedule_type,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'payment_status' => $order->payment_status,
                'subtotal' => $order->subtotal,
                'delivery_fee' => $order->delivery_fee,
                'total_amount' => $order->total_amount,
                'created_at' => $order->created_at,
                'booking_slot' => $order->bookingSlot,
                'items' => $order->items,
                'status_histories' => $order->statusHistories
                    ->sortBy('created_at')
                    ->values()
                    ->map(fn ($history) => [
                        'old_status' => $history->old_status,
                        'new_status' => $history->new_status,
                        'created_at' => $history->created_at,
                    ]),
            ],
        ]);
    }
}
