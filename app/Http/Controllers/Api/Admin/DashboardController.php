<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $summary = [
            'total_orders' => Order::count(),

            'pending_orders' => Order::where(
                'status',
                'pending'
            )->count(),

            'processing_orders' => Order::where(
                'status',
                'processing'
            )->count(),

            'completed_orders' => Order::where(
                'status',
                'completed'
            )->count(),

            'unpaid_orders' => Order::where(
                'payment_status',
                'unpaid'
            )
            ->where('status', '!=', 'cancelled')
            ->count(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan dashboard berhasil diambil.',
            'data' => $summary,
        ]);
    }
}