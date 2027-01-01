<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templat_desain', function (Blueprint $table) {
            $table->id('id_templat');
            $table->unsignedBigInteger('id_kategori');
            $table->string('nama_templat', 100);
            $table->string('deskripsi', 255)->nullable();
            $table->string('thumbnail_path', 255)->nullable();
            $table->json('konfigurasi_default')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templat_desain');
    }
};
