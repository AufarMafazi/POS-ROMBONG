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
        // Relasi ke tabel users (Siapa Kasirnya?)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->string('customer_name')->nullable(); // Nama pembeli
        $table->string('invoice_code')->unique(); // Kode unik struk (TRX-001)
        $table->integer('total_price'); // Total bayar akhir
        $table->enum('status', ['paid', 'unpaid'])->default('unpaid'); // Status bayar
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
