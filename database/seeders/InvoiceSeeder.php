<?php

namespace Database\Seeders;

use App\Models\Rental;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class InvoiceSeeder extends Seeder
{
    /**
     * Generate tagihan historis untuk setiap rental aktif.
     * Setiap rental mendapat tagihan bulanan sejak tanggal masuk.
     * Tagihan bulan-bulan lalu berstatus 'lunas', bulan ini 'belum_bayar'.
     */
    public function run(): void
    {
        // Ambil semua rental aktif
        $rentalsAktif = Rental::where('status', 'aktif')
            ->with(['room', 'tenant'])
            ->get();

        foreach ($rentalsAktif as $rental) {
            $tanggalMasuk = Carbon::parse($rental->tanggal_masuk);
            $sekarang     = Carbon::now();

            // Mulai dari bulan masuk, sampai bulan sekarang
            $bulanIterasi = $tanggalMasuk->copy()->startOfMonth();

            while ($bulanIterasi->lte($sekarang)) {
                $periode    = $bulanIterasi->format('Y-m');
                $jatuhTempo = $bulanIterasi->copy()->addMonth()->setDay(10);
                $isBulanLalu = $bulanIterasi->lt($sekarang->copy()->startOfMonth());

                // Buat invoice
                $invoice = Invoice::create([
                    'rental_id'  => $rental->id,
                    'periode'    => $periode,
                    'jatuh_tempo' => $jatuhTempo,
                    'jumlah'     => $rental->room->harga_per_bulan,
                    'status'     => $isBulanLalu ? 'lunas' : 'belum_bayar',
                ]);

                // Buat pembayaran untuk invoice yang sudah lunas
                if ($isBulanLalu) {
                    Payment::create([
                        'invoice_id'        => $invoice->id,
                        'tanggal_bayar'     => $jatuhTempo->copy()->subDays(rand(1, 8)),
                        'metode'            => rand(0, 1) ? 'transfer' : 'tunai',
                        'bukti_transfer'    => null,
                        'status_verifikasi' => 'diterima',
                        'catatan'           => 'Pembayaran diterima, terima kasih.',
                    ]);
                }

                $bulanIterasi->addMonth();
            }
        }

        // Buat 1 invoice dengan status menunggu_verifikasi (untuk demo admin)
        $rentalPertama = Rental::where('status', 'aktif')->first();
        if ($rentalPertama) {
            // Cari invoice bulan ini
            $invoiceBulanIni = Invoice::where('rental_id', $rentalPertama->id)
                ->where('periode', Carbon::now()->format('Y-m'))
                ->first();

            if ($invoiceBulanIni) {
                // Update status dan buat payment menunggu
                $invoiceBulanIni->update(['status' => 'menunggu_verifikasi']);
                Payment::create([
                    'invoice_id'        => $invoiceBulanIni->id,
                    'tanggal_bayar'     => Carbon::now()->subDays(2),
                    'metode'            => 'transfer',
                    'bukti_transfer'    => null,
                    'status_verifikasi' => 'menunggu',
                    'catatan'           => null,
                ]);
            }
        }
    }
}

