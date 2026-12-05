<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman rekap laporan tagihan bulanan.
     */
    public function index(Request $request)
    {
        $bulanTerpilih = $request->input('periode', Carbon::now()->format('Y-m'));

        $invoices = Invoice::with(['rental.tenant.user', 'rental.room'])
            ->where('periode', $bulanTerpilih)
            ->get();

        $totalTagihan  = $invoices->sum('jumlah');
        $totalLunas    = $invoices->where('status', 'lunas')->sum('jumlah');
        $totalTunggakan = $invoices->whereIn('status', ['belum_bayar', 'terlambat'])->sum('jumlah');

        $periodes = Invoice::select('periode')->distinct()->orderBy('periode', 'desc')->pluck('periode');

        return view('admin.laporan.index', compact(
            'invoices',
            'bulanTerpilih',
            'totalTagihan',
            'totalLunas',
            'totalTunggakan',
            'periodes'
        ));
    }

    /**
     * Export laporan tagihan bulanan ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $bulanTerpilih = $request->input('periode', Carbon::now()->format('Y-m'));

        $invoices = Invoice::with(['rental.tenant.user', 'rental.room'])
            ->where('periode', $bulanTerpilih)
            ->get();

        $totalTagihan   = $invoices->sum('jumlah');
        $totalLunas     = $invoices->where('status', 'lunas')->sum('jumlah');
        $totalTunggakan = $invoices->whereIn('status', ['belum_bayar', 'terlambat'])->sum('jumlah');

        $pdf = Pdf::loadView('pdf.laporan', compact(
            'invoices',
            'bulanTerpilih',
            'totalTagihan',
            'totalLunas',
            'totalTunggakan'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("laporan-tagihan-{$bulanTerpilih}.pdf");
    }

    /**
     * Cetak kwitansi pembayaran ke PDF.
     */
    public function kwitansiPdf(Payment $payment)
    {
        $payment->load(['invoice.rental.tenant.user', 'invoice.rental.room']);

        $pdf = Pdf::loadView('pdf.kwitansi', compact('payment'))
            ->setPaper('a5', 'landscape');

        return $pdf->download("kwitansi-{$payment->id}.pdf");
    }
}
