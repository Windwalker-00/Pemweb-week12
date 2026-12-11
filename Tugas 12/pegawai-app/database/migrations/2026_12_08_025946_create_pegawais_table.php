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
    Schema::create('pegawais', function (Blueprint $table) {
        $table->id();                       // ID auto increment
        $table->string('nama');             // Nama pegawai
        $table->string('posisi');           // Posisi / jabatan
        $table->unsignedBigInteger('gaji'); // Gaji, angka bulat tanpa minus
        $table->timestamps();               // created_at & updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
