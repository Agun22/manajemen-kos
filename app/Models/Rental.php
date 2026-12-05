<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'room_id',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk'  => 'date',
        'tanggal_keluar' => 'date',
    ];

    /**
     * Relasi: rental dimiliki oleh satu tenant.
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Relasi: rental merujuk ke satu kamar.
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Relasi: satu rental bisa punya banyak invoice/tagihan.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Scope: filter rental yang masih aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}

