<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Informasi Produk
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();

            // Harga dan Satuan
            $table->decimal('price', 12, 2);
            $table->string('unit', 30)->default('pack');

            // Sistem Ketersediaan Produk
            $table->string('supply_mode', 20);

            // Informasi Penyimpanan
            $table->string('storage_type', 20)->nullable();

            // Informasi Stok
            $table->unsignedInteger('stock_quantity')->nullable();
            $table->unsignedInteger('min_order_qty')->default(1);

            // Informasi Persiapan
            $table->unsignedSmallInteger(
                'preparation_time_minutes'
            )->nullable();

            $table->unsignedSmallInteger(
                'preorder_lead_time_hours'
            )->nullable();

            // Gambar Produk
            $table->string('image')->nullable();

            // Status Produk
            $table->boolean('is_available')->default(true);
            $table->boolean('is_active')->default(true);

            // Timestamp
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};