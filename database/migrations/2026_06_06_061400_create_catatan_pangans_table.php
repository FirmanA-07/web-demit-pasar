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
        Schema::create('pangans', function (Blueprint $table) {
            table->id();
            $table->string('nama_komoditas');
            $table->integer('harga');
            $table->integer('pasokan');
            $table->string('lokasi_pasar');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Harus disamakan dengan nama tabel di atas (pangans)
        Schema::dropIfExists('pangans');
    }
};
