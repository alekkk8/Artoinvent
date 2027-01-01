<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->unsignedBigInteger('id_admin');
            $table->unsignedBigInteger('id_kategori');
            $table->string('nama_produk', 100);
            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('stok')->default(0);
            $table->string('foto_path', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_admin')->references('id_admin')->on('admin')->restrictOnDelete();
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
