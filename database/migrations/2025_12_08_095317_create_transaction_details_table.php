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
    Schema::create('transaction_details', function (Blueprint $table) {
        $table->id();
        // Relasi ke transaksi utama (Struk mana?)
        $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
        // Relasi ke menu (Beli menu apa?)
        $table->foreignId('menu_id')->constrained()->onDelete('cascade');
        
        $table->integer('quantity'); // Jumlah beli (misal: 2 porsi)
        $table->integer('unit_price'); // Harga satuan saat itu
        $table->integer('subtotal'); // Total harga per item (quantity * unit_price)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
