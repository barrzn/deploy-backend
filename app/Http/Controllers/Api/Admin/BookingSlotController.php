<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class BookingSlotController extends Controller
{
    /**
     * Menampilkan seluruh slot booking untuk admin.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'fulfillment_type' => ['nullable', 'in:pickup,delivery'],
        ]);

        $slots = BookingSlot::query()
            ->when($filters['date'] ?? null, function ($query, $date) {
                $query->whereDate('slot_date', $date);
            })
            ->when($filters['fulfillment_type'] ?? null, function ($query, $type) {
                $query->where('fulfillment_type', $type);
            })
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar slot booking berhasil diambil.',
            'data' => $slots,
        ]);
    }

    /**
     * Membuat slot booking baru.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'slot_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'fulfillment_type' => ['required', 'in:pickup,delivery'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_available' => ['sometimes', 'boolean'],
        ]);

        $duplicate = BookingSlot::query()
            ->where('slot_date', $data['slot_date'])
            ->where('start_time', $data['start_time'])
            ->where('end_time', $data['end_time'])
            ->where('fulfillment_type', $data['fulfillment_type'])
            ->exists();

        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' => 'Slot dengan tanggal, waktu, dan jenis pemenuhan tersebut sudah tersedia.',
            ], 422);
        }

        $slot = BookingSlot::create([
            ...$data,
            'reserved_count' => 0,
            'is_available' => $data['is_available'] ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Slot booking berhasil dibuat.',
            'data' => $slot,
        ], 201);
    }

    /**
     * Menampilkan detail satu slot.
     */
    public function show(string $id): JsonResponse
    {
        $slot = BookingSlot::withCount('orders')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $slot,
        ]);
    }

    /**
     * Mengubah slot booking.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $slot = BookingSlot::findOrFail($id);

        $data = $request->validate([
            'slot_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'fulfillment_type' => ['required', 'in:pickup,delivery'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_available' => ['required', 'boolean'],
        ]);

        $duplicate = BookingSlot::query()
            ->where('id', '!=', $slot->id)
            ->where('slot_date', $data['slot_date'])
            ->where('start_time', $data['start_time'])
            ->where('end_time', $data['end_time'])
            ->where('fulfillment_type', $data['fulfillment_type'])
            ->exists();

        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' => 'Slot dengan tanggal, waktu, dan jenis pemenuhan tersebut sudah tersedia.',
            ], 422);
        }

        $slot = DB::transaction(function () use ($slot, $data) {
            $lockedSlot = BookingSlot::whereKey($slot->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data['capacity'] < $lockedSlot->reserved_count) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Kapasitas tidak boleh lebih kecil dari jumlah pesanan yang sudah masuk.',
                ], 422));
            }

            $lockedSlot->update($data);

            return $lockedSlot->fresh();
        });

        return response()->json([
            'success' => true,
            'message' => 'Slot booking berhasil diperbarui.',
            'data' => $slot,
        ]);
    }

    /**
     * Menghapus slot yang belum digunakan pesanan.
     */
    public function destroy(string $id): JsonResponse
    {
        $slot = BookingSlot::findOrFail($id);

        if ($slot->orders()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Slot tidak dapat dihapus karena sudah memiliki riwayat pesanan. Nonaktifkan slot jika tidak ingin digunakan lagi.',
            ], 422);
        }

        $slot->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slot booking berhasil dihapus.',
        ]);
    }
}