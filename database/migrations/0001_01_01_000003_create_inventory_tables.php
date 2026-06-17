<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id('supplier_id');
            $table->string('nama_supplier', 100);
            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id('kategori_id');
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->id('barang_id');
            $table->foreignId('supplier_id')->constrained('supplier', 'supplier_id')->cascadeOnDelete();
            $table->string('kode_barang', 20)->unique();
            $table->string('nama_barang', 100);
            $table->string('foto_barang', 255)->nullable();
            $table->integer('stok')->default(0);
            $table->decimal('harga_beli', 15, 2)->nullable();
            $table->decimal('harga_jual', 15, 2)->nullable();
            $table->integer('lead_time')->default(1);
            $table->integer('safety_stock')->default(0);
            $table->integer('reorder_point')->default(0);
            $table->enum('status_barang', ['AMAN', 'PERLU ORDER'])->default('AMAN');
            $table->timestamps();
        });

        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id('masuk_id');
            $table->foreignId('barang_id')->constrained('barang', 'barang_id')->cascadeOnDelete();
            $table->date('tanggal');
            $table->integer('jumlah');
            $table->timestamps();
        });

        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id('keluar_id');
            $table->foreignId('barang_id')->constrained('barang', 'barang_id')->cascadeOnDelete();
            $table->date('tanggal');
            $table->integer('jumlah');
            $table->timestamps();
        });

        Schema::create('perhitungan_stok', function (Blueprint $table) {
            $table->id('perhitungan_id');
            $table->foreignId('barang_id')->unique()->constrained('barang', 'barang_id')->cascadeOnDelete();
            $table->integer('rata_penjualan')->nullable();
            $table->integer('safety_stock')->nullable();
            $table->integer('reorder_point')->nullable();
            $table->date('tanggal_hitung')->nullable();
            $table->timestamps();
        });

        Schema::create('notifikasi_stok', function (Blueprint $table) {
            $table->id('notif_id');
            $table->foreignId('barang_id')->nullable()->constrained('barang', 'barang_id')->nullOnDelete();
            $table->text('pesan')->nullable();
            $table->enum('status_baca', ['BELUM', 'SUDAH'])->default('BELUM');
            $table->timestamp('tanggal')->useCurrent();
            $table->timestamps();
        });

        Schema::create('barang_kategori', function (Blueprint $table) {
            $table->foreignId('barang_id')->constrained('barang', 'barang_id')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori', 'kategori_id')->cascadeOnDelete();
            $table->primary(['barang_id', 'kategori_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_kategori');
        Schema::dropIfExists('notifikasi_stok');
        Schema::dropIfExists('perhitungan_stok');
        Schema::dropIfExists('barang_keluar');
        Schema::dropIfExists('barang_masuk');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('supplier');
    }
};
