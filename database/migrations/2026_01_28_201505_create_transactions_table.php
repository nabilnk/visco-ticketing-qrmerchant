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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique(); // ID Unik untuk Barcode
            $table->foreignId('ticket_id')->constrained();
            $table->string('name');
            $table->string('email');
            $table->string('whatsapp');
            $table->string('proof_img')->nullable(); // Foto bukti transfer
            $table->enum('status', ['PENDING', 'SUCCESS', 'REJECTED'])->default('PENDING');
            $table->boolean('is_scanned')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
