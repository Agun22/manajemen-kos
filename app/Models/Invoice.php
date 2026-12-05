<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'periode',
        'jatuh_tempo',
        'jumlah',
        'status',
    ];

    protected $casts = [
        'jatuh_tempo' => 'date',
    ];

    /**
     * Relasi: invoice berelasi ke satu rental/kontrak sewa.
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    /**
     * Relasi: satu invoice bisa punya banyak percobaan pembayaran.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Ambil pembayaran terakhir yang diterima.
     */
    public function acceptedPayment()
    {
        return $this->hasOne(Payment::class)->where('status_verifikasi', 'diterima')->latest();
    }

    /**
     * Cek dan perbarui status invoice jika melewati jatuh tempo.
     * Hanya invoice 'belum_bayar' yang bisa berubah ke 'terlambat'.
     */
    public function updateStatusTerlambat(): void
    {
        if (
            $this->status === 'belum_bayar'
            && Carbon::today()->gt($this->jatuh_tempo)
        ) {
            $this->update(['status' => 'terlambat']);
        }
    }

    /**
     * Format jumlah tagihan ke rupiah.
     */
    public function getJumlahFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    /**
     * Format periode (YYYY-MM) menjadi nama bulan-tahun Indonesia.
     */
    public function getPeriodeLabelAttribute(): string
    {
        $bulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',   '05' => 'Mei',       '06' => 'Juni',
            '07' => 'Juli',    '08' => 'Agustus',   '09' => 'September',
            '10' => 'Oktober', '11' => 'November',  '12' => 'Desember',
        ];
        [$tahun, $bln] = explode('-', $this->periode);
        return ($bulan[$bln] ?? $bln) . ' ' . $tahun;
    }

    /**
     * Scope: hanya invoice yang belum lunas.
     */
    public function scopeBelumLunas($query)
    {
        return $query->whereNotIn('status', ['lunas']);
    }

    /**
     * Scope: invoice yang sudah terlambat.
     */
    public function scopeTerlambat($query)
    {
        return $query->where('status', 'terlambat');
    }
}

