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
    Schema::create('penyewaans', function (Blueprint $table) {

        $table->id();

        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        $table->date('tanggal_sewa');

        $table->date('tanggal_kembali');

        $table->integer('total_harga')->default(0);

        $table->enum('status',[
            'Menunggu',
            'Diproses',
            'Disewa',
            'Selesai',
            'Dibatalkan'
        ])->default('Menunggu');

        $table->timestamps();

    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
