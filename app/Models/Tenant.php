<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'no_hp',
        'no_ktp',
        'alamat_asal',
        'kontak_darurat',
    ];

    /**
     * Relasi: tenant berelasi ke satu akun user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: satu tenant bisa punya banyak riwayat sewa.
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Relasi: ambil rental aktif tenant saat ini.
     */
    public function activeRental()
    {
        return $this->hasOne(Rental::class)->where('status', 'aktif')->latest();
    }
}

