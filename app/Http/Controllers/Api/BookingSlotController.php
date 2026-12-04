<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingSlotController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // Validasi parameter pencarian slot
        $filters = $request->validate([
            'date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
            'fulfillment_type' => [
                'required',
                'in:pickup,delivery',
            ],
        ]);

        $date = $filters['date'];

        // Ambil slot yang masih memiliki kapasitas
        $slots = BookingSlot::query()
            ->whereDate('slot_date', $date)
            ->where('fulfillment_type', $filters['fulfillment_type'])
            ->where('is_available', true)
            ->whereColumn('reserved_count', '<', 'capacity')
            ->when($date === now()->toDateString(), function ($query) {
                $query->where('start_time', '>', now()->format('H:i:s'));
            })
            ->orderBy('start_time')
            ->get([
                'id',
                'slot_date',
                'start_time',
                'end_time',
                'fulfillment_type',
                'capacity',
                'reserved_count',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Daftar slot booking berhasil diambil.',
            'data' => $slots,
        ]);
    }
}