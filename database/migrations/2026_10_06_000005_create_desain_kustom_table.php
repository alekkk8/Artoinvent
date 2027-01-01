<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desain_kustom', function (Blueprint $table) {
            $table->id('id_desain');
            $table->unsignedBigInteger('id_templat');
            $table->char('token_tautan', 36)->unique();
            $table->string('nama_rancangan', 100)->nullable();
            $table->json('konfigurasi_desain');
            $table->timestamps();

            $table->foreign('id_templat')->references('id_templat')->on('templat_desain')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desain_kustom');
    }
};
