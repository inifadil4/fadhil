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
    Schema::create('alat_campings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kategori_id')
              ->constrained('kategoris')
              ->onDelete('cascade');

        $table->string('nama_alat');
        $table->integer('harga_sewa');
        $table->integer('stok');
        $table->string('gambar')->nullable();
        $table->text('deskripsi')->nullable();

        $table->enum('status', ['Tersedia', 'Dipinjam'])
              ->default('Tersedia');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alat_campings');
    }
};
