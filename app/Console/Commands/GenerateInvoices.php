<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateInvoices extends Command
{
    /**
     * Nama dan signature console command.
     */
    protected $signature = 'invoices:generate {--periode= : Periode format YYYY-MM (default: bulan ini)}';

    /**
     * Deskripsi command.
     */
    protected $description = 'Generate tagihan bulanan otomatis untuk semua rental aktif serta update tagihan terlambat.';

    /**
     * Eksekusi perintah console.
     */
    public function handle()
    {
        $periode = $this->option('periode') ?: Carbon::now()->format('Y-m');
        $jatuhTempo = Carbon::parse($periode . '-01')->setDay(10);

        $this->info("Menjalankan generate tagihan untuk periode {$periode}...");

        // 1. Update tagihan lama yang sudah melewati jatuh tempo menjadi 'terlambat'
        $updatedTerlambat = Invoice::where('status', 'belum_bayar')
            ->whereDate('jatuh_tempo', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        if ($updatedTerlambat > 0) {
            $this->warn("Terdapat {$updatedTerlambat} tagihan jatuh tempo yang diubah menjadi 'terlambat'.");
        }

        // 2. Ambil seluruh rental berstatus aktif
        $activeRentals = Rental::where('status', 'aktif')->with('room', 'tenant.user')->get();

        $generatedCount = 0;
        $skippedCount = 0;

        foreach ($activeRentals as $rental) {
            // Cegah duplikasi tagihan untuk rental dan periode yang sama
            $exists = Invoice::where('rental_id', $rental->id)
                ->where('periode', $periode)
                ->exists();

            if ($exists) {
                $skippedCount++;
                continue;
            }

            Invoice::create([
                'rental_id'   => $rental->id,
                'periode'     => $periode,
                'jatuh_tempo' => $jatuhTempo,
                'jumlah'      => $rental->room->harga_per_bulan,
                'status'      => 'belum_bayar',
            ]);

            $generatedCount++;
        }

        $this->info("Selesai! {$generatedCount} tagihan baru berhasil dibuat, {$skippedCount} dilewati (sudah ada).");

        return Command::SUCCESS;
    }
}
