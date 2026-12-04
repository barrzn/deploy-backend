
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Nomor WhatsApp Pengguna
            $table->string('phone', 20)->nullable();

            // Role Pengguna
            // Default: customer
            $table->string('role', 20)->default('customer');

            // Status Akun
            $table->boolean('is_active')->default(true);

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menghapus kolom tambahan
            $table->dropColumn([
                'phone',
                'role',
                'is_active'
            ]);

        });
    }
};
