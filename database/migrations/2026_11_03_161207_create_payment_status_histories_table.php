<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('old_payment_status', 30)->nullable();
            $table->string('new_payment_status', 30);

            $table->timestamps();

            $table->index(
                ['order_id', 'created_at'],
                'payment_histories_order_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_status_histories');
    }
};