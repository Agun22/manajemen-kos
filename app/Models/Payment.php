<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'tanggal_bayar',
        'metode',
        'bukti_transfer',
        'status_verifikasi',
        'catatan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    /**
     * Relasi: payment berelasi ke satu invoice.
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Helper: apakah pembayaran ini sudah diterima?
     */
    public function isDiterima(): bool
    {
        return $this->status_verifikasi === 'diterima';
    }

    /**
     * Helper: apakah pembayaran ini ditolak?
     */
    public function isDitolak(): bool
    {
        return $this->status_verifikasi === 'ditolak';
    }
}

