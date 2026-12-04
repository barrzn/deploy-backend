
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Foreign Key ke Orders
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            // Foreign Key ke Products
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Snapshot Informasi Produk
            $table->string('product_name', 150);
            $table->decimal('unit_price', 12, 2);
            $table->string('unit', 30);

            // Kuantitas Produk
            $table->unsignedInteger('quantity');

            // Subtotal Produk
            $table->decimal('subtotal', 12, 2);

            // Catatan Khusus Produk
            $table->text('notes')->nullable();

            // Timestamp
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
