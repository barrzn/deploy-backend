
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nomor Transaksi
            $table->string('order_number', 30)->unique();

            // Foreign Key ke Users
            // Nullable untuk mendukung Guest Checkout
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Foreign Key ke Booking Slots
            // Nullable untuk pesanan Immediate
            $table->foreignId('booking_slot_id')
                ->nullable()
                ->constrained('booking_slots')
                ->nullOnDelete();

            // Informasi Pelanggan
            $table->string('customer_name', 100);
            $table->string('customer_phone', 20);
            $table->string('customer_email', 150)->nullable();

            // Metode Pemenuhan Pesanan
            $table->string('fulfillment_type', 20);

            // Jenis Jadwal Pemesanan
            $table->string('schedule_type', 20);

            // Alamat dan Catatan
            $table->text('delivery_address')->nullable();
            $table->text('notes')->nullable();

            // Status Pesanan
            $table->string('status', 30)->default('pending');

            // Informasi Pembayaran COD
            $table->string('payment_method', 20)->default('cod');
            $table->string('payment_status', 20)->default('unpaid');

            // Informasi Harga
            $table->decimal('subtotal', 12, 2);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            // Waktu Perubahan Status
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // Index untuk pencarian pesanan admin
            $table->index(['status', 'created_at']);

            // Timestamp
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
