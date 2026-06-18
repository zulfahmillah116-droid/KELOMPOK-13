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
    Schema::create('log_stok', function (Blueprint $table) {
        $table->id();
        // PERBAIKAN: Tambahkan ->references('barang_id') secara manual
        $table->foreignId('barang_id')->constrained('barang', 'barang_id')->onDelete('cascade');
        $table->integer('jumlah');
        $table->string('tipe'); 
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_stok');
    }
};
