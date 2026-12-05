<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel tenants: data detail penghuni kos.
     * Berelasi 1-to-1 dengan tabel users.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // relasi ke users
            $table->string('no_hp');
            $table->string('no_ktp')->unique();       // nomor KTP unik
            $table->text('alamat_asal');
            $table->string('kontak_darurat');         // nama & nomor kontak darurat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
