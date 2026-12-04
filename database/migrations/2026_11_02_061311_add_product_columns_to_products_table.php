<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Informasi dasar produk
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Harga dan satuan
            $table->decimal('price', 12, 2);
            $table->string('unit', 50);

            // Sistem persediaan
            $table->string('supply_mode', 30);
            $table->string('storage_type', 30);

            // Stok dan ketentuan pemesanan
            $table->unsignedInteger('stock_quantity')->nullable();
            $table->unsignedInteger('min_order_qty')->default(1);

            // Waktu persiapan produk
            $table->unsignedInteger('preparation_time_minutes')
                ->nullable();

            $table->unsignedInteger('preorder_lead_time_hours')
                ->nullable();

            // Gambar dan status produk
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->dropColumn([
                'name',
                'slug',
                'description',
                'price',
                'unit',
                'supply_mode',
                'storage_type',
                'stock_quantity',
                'min_order_qty',
                'preparation_time_minutes',
                'preorder_lead_time_hours',
                'image',
                'is_available',
                'is_active',
            ]);
        });
    }
};