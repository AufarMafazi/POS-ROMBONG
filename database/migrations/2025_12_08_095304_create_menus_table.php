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
    Schema::create('menus', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel categories (Kategori apa?)
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        
        $table->string('name'); // Nama menu (Soto Daging)
        $table->integer('price'); // Harga
        $table->integer('stock'); // Stok tersedia
        $table->string('image')->nullable(); // Foto menu (boleh kosong)
        $table->text('description')->nullable(); // Penjelasan (boleh kosong)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
