<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kamar',
        'tipe',
        'harga_per_bulan',
        'fasilitas',
        'status',
        'foto',
    ];

    /**
     * Relasi: satu kamar bisa punya banyak riwayat sewa.
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Relasi: ambil rental yang sedang aktif (jika ada).
     */
    public function activeRental()
    {
        return $this->hasOne(Rental::class)->where('status', 'aktif');
    }

    /**
     * Format harga_per_bulan ke rupiah.
     */
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_per_bulan, 0, ',', '.');
    }

    /**
     * Helper: apakah kamar tersedia untuk disewa?
     */
    public function isAvailable(): bool
    {
        return $this->status === 'kosong';
    }
}

