<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel rooms: menyimpan data kamar kos.
     * Status: kosong | terisi | perbaikan
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kamar')->unique();          // kode unik kamar (misal: A-01)
            $table->string('tipe');                           // tipe kamar (standar/deluxe/vip)
            $table->unsignedBigInteger('harga_per_bulan');   // harga sewa per bulan
            $table->text('fasilitas')->nullable();            // list fasilitas kamar
            $table->enum('status', ['kosong', 'terisi', 'perbaikan'])->default('kosong');
            $table->string('foto')->nullable();               // path foto kamar di storage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
