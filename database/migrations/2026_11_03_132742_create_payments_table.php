<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel payments: bukti pembayaran dari penghuni.
     * Admin memverifikasi setiap pembayaran (terima/tolak).
     * Jika diterima, invoice terkait berubah jadi 'lunas'.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade'); // relasi ke invoices
            $table->date('tanggal_bayar');
            $table->enum('metode', ['transfer', 'tunai']);
            $table->string('bukti_transfer')->nullable();  // path file bukti transfer di storage
            $table->enum('status_verifikasi', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan')->nullable();           // catatan admin saat terima/tolak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
