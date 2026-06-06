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
    Schema::create('komoditas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_komoditas'); // Beras, Cabai Merah, Bawang Merah
        $table->string('satuan')->default('kg');
        $table->decimal('harga_acuan', 10, 2); // Batas acuan dasar untuk alert kenaikan 20%
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komoditas');
    }
};
