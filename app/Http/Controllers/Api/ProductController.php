<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()
            ->where('is_active', true)
            ->where('is_available', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
                'description',
                'price',
                'unit',
                'supply_mode',
                'storage_type',
                'stock_quantity',
                'image',
                'is_available',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil.',
            'data' => $products,
        ]);
    }
}
