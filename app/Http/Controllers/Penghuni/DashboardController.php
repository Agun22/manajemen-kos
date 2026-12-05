<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard penghuni kos: info kamar aktif, tagihan berjalan, riwayat bayar.
     */
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            abort(403, 'Data profil penghuni belum terdaftar.');
        }

        // Ambil sewa aktif penghuni
        $activeRental = $tenant->activeRental()->with('room')->first();

        // Ambil tagihan yang belum bayar atau menunggu verifikasi
        $tagihanAktif = collect();
        if ($activeRental) {
            $tagihanAktif = Invoice::where('rental_id', $activeRental->id)
                ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'terlambat'])
                ->orderBy('jatuh_tempo')
                ->get();
        }

        // 5 riwayat pembayaran terakhir
        $recentPayments = Payment::whereHas('invoice.rental', function ($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id);
        })->with('invoice.rental.room')
          ->latest('tanggal_bayar')
          ->take(5)
          ->get();

        return view('penghuni.dashboard', compact('tenant', 'activeRental', 'tagihanAktif', 'recentPayments'));
    }
}
