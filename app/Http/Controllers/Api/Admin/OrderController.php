<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\BookingSlot;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $orders = Order::query()
            ->with('items')
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan berhasil diambil.',
            'data' => $orders,
        ]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,confirmed,processing,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($request, $id, $validated) {
            // Kunci pesanan agar tidak diproses bersamaan oleh dua admin.
            $order = Order::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                abort(422, 'Status pesanan tidak berubah.');
            }

            $allowedTransitions = [
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['processing', 'cancelled'],
                'processing' => ['completed', 'cancelled'],
                'completed' => [],
                'cancelled' => [],
            ];

            if (!in_array($newStatus, $allowedTransitions[$oldStatus] ?? [], true)) {
                abort(422, 'Perubahan status pesanan tidak diizinkan.');
            }

            // Jika pesanan dibatalkan, kembalikan stok dan kapasitas booking.
            if ($newStatus === 'cancelled') {
                $items = $order->items()
                    ->orderBy('product_id')
                    ->get();

                $productIds = $items->pluck('product_id')->unique()->values();

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $products->get($item->product_id);

                    if (!$product) {
                        abort(409, 'Produk pesanan tidak ditemukan. Pembatalan tidak dapat diproses.');
                    }

                    if ($product->supply_mode === 'ready_stock') {
                        $product->stock_quantity =
                            (int) $product->stock_quantity + (int) $item->quantity;

                        $product->save();
                    }
                }

                if ($order->booking_slot_id !== null) {
                    $slot = BookingSlot::query()
                        ->whereKey($order->booking_slot_id)
                        ->lockForUpdate()
                        ->first();

                    if ($slot) {
                        if ((int) $slot->reserved_count <= 0) {
                            abort(409, 'Kapasitas booking tidak valid. Pembatalan tidak dapat diproses.');
                        }

                        $slot->reserved_count -= 1;
                        $slot->save();
                    }
                }
            }

            $order->status = $newStatus;

            if ($newStatus === 'confirmed') {
                $order->confirmed_at = now();
            }

            if ($newStatus === 'completed') {
                $order->completed_at = now();
            }

            if ($newStatus === 'cancelled') {
                $order->cancelled_at = now();
            }

            $order->save();

            $history = $order->statusHistories()->make([
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes' => $validated['notes'] ?? null,
            ]);

            $history->changed_by = $request->user()->id;
            $history->save();

            return $order;
        }, 3);

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui.',
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::query()
            ->with([
                'user:id,name,email',
                'bookingSlot:id,slot_date,start_time,end_time,fulfillment_type',
                'items:id,order_id,product_id,product_name,unit_price,unit,quantity,subtotal,notes',
                'statusHistories.changedBy:id,name',
                'paymentStatusHistories.changedBy:id,name',
            ])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil diambil.',
            'data' => $order,
        ]);
    }

    public function updatePaymentStatus(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'string', 'in:paid'],
        ]);

        $order = DB::transaction(function () use ($request, $id, $validated) {
            $order = Order::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'cancelled') {
                abort(422, 'Pesanan yang dibatalkan tidak dapat dikonfirmasi pembayarannya.');
            }

            if ($order->payment_status === 'paid') {
                abort(422, 'Pembayaran pesanan ini sudah dikonfirmasi.');
            }

            $oldPaymentStatus = $order->payment_status;
            $newPaymentStatus = $validated['payment_status'];

            $order->payment_status = $newPaymentStatus;
            $order->save();

            // Simpan histori pembayaran
            $history = $order->paymentStatusHistories()->make([
                'old_payment_status' => $oldPaymentStatus,
                'new_payment_status' => $newPaymentStatus,
            ]);

            $history->changed_by = $request->user()->id;
            $history->save();

            return $order;
        }, 3);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi.',
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'payment_status' => $order->payment_status,
            ],
        ]);
    }
    

}
