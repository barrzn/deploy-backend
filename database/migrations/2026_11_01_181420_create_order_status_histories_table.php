
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Foreign Key ke Orders
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            // Admin yang mengubah status
            // Nullable jika perubahan dilakukan sistem
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Status Sebelumnya
            // NULL jika merupakan histori pertama
            $table->string('old_status', 30)->nullable();

            // Status Terbaru
            $table->string('new_status', 30);

            // Catatan Perubahan
            $table->text('notes')->nullable();

            // Timestamp
            $table->timestamps();

            // Index untuk pencarian histori pesanan
            $table->index(
                ['order_id', 'created_at'],
                'order_histories_order_created_index'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
