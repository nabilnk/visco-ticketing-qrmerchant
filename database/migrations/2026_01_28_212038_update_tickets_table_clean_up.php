<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Cek jika kolom quota ada, maka hapus
            if (Schema::hasColumn('tickets', 'quota')) {
                $table->dropColumn('quota');
            }
            // Cek jika kolom qr_path belum ada, maka tambah
            if (!Schema::hasColumn('tickets', 'qr_path')) {
                $table->string('qr_path')->after('image')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->integer('quota')->nullable();
            $table->dropColumn('qr_path');
        });
    }
};
