<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_slots', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Informasi Jadwal
            $table->date('slot_date');
            $table->time('start_time');
            $table->time('end_time');

            // Jenis Pemenuhan Pesanan
            $table->string('fulfillment_type', 20);

            // Kapasitas Booking
            $table->unsignedInteger('capacity');
            $table->unsignedInteger('reserved_count')->default(0);

            // Status Jadwal
            $table->boolean('is_available')->default(true);

            // Mencegah jadwal duplikat
            $table->unique(
                ['slot_date', 'start_time', 'end_time', 'fulfillment_type'],
                'booking_slots_unique_slot'
            );

            // Index untuk pencarian jadwal
            $table->index(['slot_date', 'is_available']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_slots');
    }
};