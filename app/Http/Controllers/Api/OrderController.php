<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingSlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // 1. Validasi data yang dikirim dari React
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],

            'fulfillment_type' => ['required', 'in:pickup,delivery'],
            'schedule_type' => ['required', 'in:immediate,scheduled'],

            'delivery_address' => [
                'nullable',
                'required_if:fulfillment_type,delivery',
                'string',
                'max:1000',
            ],

            'booking_slot_id' => [
                'nullable',
                'required_if:schedule_type,scheduled',
                'integer',
                'exists:booking_slots,id',
            ],

            'notes' => ['nullable', 'string', 'max:1000'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:9999',
            ],
        ]);

        // 2. Proses penyimpanan dalam satu transaksi database
        $order = DB::transaction(function () use ($data, $request) {

            $orderItems = [];
            $subtotal = 0;

            // Periksa produk dan hitung harga dari database
            foreach ($data['items'] as $item) {
                $product = Product::query()
                    ->whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$product ||
                    !$product->is_active ||
                    !$product->is_available
                ) {
                    throw ValidationException::withMessages([
                        'items' => [
                            'Salah satu produk tidak tersedia.',
                        ],
                    ]);
                }

                $quantity = (int) $item['quantity'];

                // Periksa dan kurangi stok untuk ready stock
                if ($product->supply_mode === 'ready_stock') {
                    if (
                        $product->stock_quantity === null ||
                        $product->stock_quantity < $quantity
                    ) {
                        throw ValidationException::withMessages([
                            'items' => [
                                'Stok produk ' . $product->name .
                                ' tidak mencukupi.',
                            ],
                        ]);
                    }

                    $product->stock_quantity -= $quantity;
                    $product->save();
                }

                // Harga selalu berasal dari database
                $unitPrice = (float) $product->price;
                $itemSubtotal = $unitPrice * $quantity;

                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'unit' => $product->unit,
                    'quantity' => $quantity,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // 3. Periksa slot jika pesanan terjadwal
            $bookingSlotId = null;

            if ($data['schedule_type'] === 'scheduled') {
                $slot = BookingSlot::query()
                    ->whereKey($data['booking_slot_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$slot ||
                    !$slot->is_available ||
                    $slot->reserved_count >= $slot->capacity ||
                    $slot->fulfillment_type !== $data['fulfillment_type']
                ) {
                    throw ValidationException::withMessages([
                        'booking_slot_id' => [
                            'Slot booking tidak tersedia.',
                        ],
                    ]);
                }

                // Satu pesanan menggunakan satu kapasitas slot
                $slot->reserved_count += 1;
                $slot->save();

                $bookingSlotId = $slot->id;
            }

            // 4. Hitung total
            $deliveryFee = 0;
            $totalAmount = $subtotal + $deliveryFee;

            // 5. Buat pesanan utama
            $order = new Order();

            $order->order_number =
                'ORD-' . now()->format('YmdHis') . '-' .
                Str::upper(Str::random(5));

            $order->user_id = $request->user()?->id;
            $order->booking_slot_id = $bookingSlotId;

            $order->customer_name = $data['customer_name'];
            $order->customer_phone = $data['customer_phone'];
            $order->customer_email = $data['customer_email'] ?? null;

            $order->fulfillment_type = $data['fulfillment_type'];
            $order->schedule_type = $data['schedule_type'];

            $order->delivery_address =
                $data['delivery_address'] ?? null;

            $order->notes = $data['notes'] ?? null;

            $order->status = 'pending';
            $order->payment_method = 'whatsapp';
            $order->payment_status = 'unpaid';

            $order->subtotal = $subtotal;
            $order->delivery_fee = $deliveryFee;
            $order->total_amount = $totalAmount;

            $order->save();

            // 6. Simpan detail produk pesanan
            foreach ($orderItems as $itemData) {
                $orderItem = new OrderItem();

                $orderItem->order_id = $order->id;
                $orderItem->product_id = $itemData['product_id'];
                $orderItem->product_name = $itemData['product_name'];
                $orderItem->unit_price = $itemData['unit_price'];
                $orderItem->unit = $itemData['unit'];
                $orderItem->quantity = $itemData['quantity'];
                $orderItem->subtotal = $itemData['subtotal'];

                $orderItem->save();
            }

            // 7. Catat riwayat status pertama
            $history = new OrderStatusHistory();

            $history->order_id = $order->id;
            $history->changed_by = $request->user()?->id;
            $history->old_status = null;
            $history->new_status = 'pending';
            $history->notes = 'Pesanan dibuat oleh pelanggan.';

            $history->save();

            return $order;
        }, 3);

        // 8. Berikan respons kepada React
        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat.',
            'data' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'subtotal' => $order->subtotal,
                'delivery_fee' => $order->delivery_fee,
                'total_amount' => $order->total_amount,
            ],
        ], 201);
    }
}