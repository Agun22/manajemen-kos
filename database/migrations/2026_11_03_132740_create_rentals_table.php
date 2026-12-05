<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel rentals: mencatat kontrak sewa kamar.
     * Satu tenant bisa punya banyak rental (riwayat sewa).
     * Status aktif: kamar sedang disewa. Status selesai: sudah keluar.
     */
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade'); // relasi ke tenants
            $table->foreignId('room_id')->constrained()->onDelete('cascade');   // relasi ke rooms
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();  // null = masih aktif
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
