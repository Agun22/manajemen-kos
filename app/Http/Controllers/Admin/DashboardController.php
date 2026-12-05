<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin dengan statistik ringkasan dan grafik pendapatan.
     */
    public function index()
    {
        // Statistik kamar
        $totalKamar     = Room::count();
        $kamarTerisi    = Room::where('status', 'terisi')->count();
        $kamarKosong    = Room::where('status', 'kosong')->count();
        $kamarPerbaikan = Room::where('status', 'perbaikan')->count();

        // Pendapatan bulan ini (invoice lunas di bulan berjalan)
        $bulanIni = Carbon::now()->format('Y-m');
        $pendapatanBulanIni = Invoice::where('periode', $bulanIni)
            ->where('status', 'lunas')
            ->sum('jumlah');

        // Tagihan belum bayar dan terlambat
        $tagihanBelumBayar = Invoice::whereIn('status', ['belum_bayar', 'terlambat'])->count();
        $tagihanTerlambat  = Invoice::where('status', 'terlambat')->count();

        // Pembayaran menunggu verifikasi
        $menungguVerifikasi = Payment::where('status_verifikasi', 'menunggu')->count();

        // Data grafik: pendapatan 6 bulan terakhir
        $grafikData = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $label = $bulan->translatedFormat('M Y');
            $total = Invoice::where('periode', $bulan->format('Y-m'))
                ->where('status', 'lunas')
                ->sum('jumlah');
            $grafikData[] = [
                'label' => $label,
                'total' => $total,
            ];
        }

        return view('admin.dashboard', compact(
            'totalKamar', 'kamarTerisi', 'kamarKosong', 'kamarPerbaikan',
            'pendapatanBulanIni', 'tagihanBelumBayar', 'tagihanTerlambat',
            'menungguVerifikasi', 'grafikData'
        ));
    }
}
