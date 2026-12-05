<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel invoices: tagihan bulanan per rental.
     * Kolom 'periode' format 'YYYY-MM' untuk identifikasi bulan tagihan.
     * Status otomatis berubah ke 'terlambat' jika melewati jatuh_tempo.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->onDelete('cascade'); // relasi ke rentals
            $table->string('periode');           // format: YYYY-MM (contoh: 2024-11)
            $table->date('jatuh_tempo');         // batas tanggal pembayaran
            $table->unsignedBigInteger('jumlah'); // nominal tagihan
            $table->enum('status', [
                'belum_bayar',
                'menunggu_verifikasi',
                'lunas',
                'terlambat',
            ])->default('belum_bayar');
            $table->timestamps();

            // Cegah duplikat tagihan untuk rental yang sama pada periode yang sama
            $table->unique(['rental_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
