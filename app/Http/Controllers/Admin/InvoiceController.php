<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class InvoiceController extends Controller
{
    /**
     * Menampilkan daftar tagihan dengan filter periode dan status.
     */
    public function index(Request $request)
    {
        // Perbarui status tagihan yang lewat jatuh tempo secara otomatis
        Invoice::where('status', 'belum_bayar')
            ->whereDate('jatuh_tempo', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $query = Invoice::with(['rental.tenant.user', 'rental.room', 'payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('periode')) {
            $query->where('periode', $request->periode);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('rental.tenant.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('rental.room', function ($q) use ($search) {
                $q->where('kode_kamar', 'like', "%{$search}%");
            });
        }

        $invoices = $query->latest('jatuh_tempo')->paginate(10)->withQueryString();

        // Ambil daftar periode unik untuk dropdown filter
        $periodes = Invoice::select('periode')->distinct()->orderBy('periode', 'desc')->pluck('periode');

        return view('admin.tagihan.index', compact('invoices', 'periodes'));
    }

    /**
     * Detail tagihan beserta riwayat pembayarannya.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['rental.tenant.user', 'rental.room', 'payments']);
        return view('admin.tagihan.show', compact('invoice'));
    }

    /**
     * Tombol manual admin: Generate tagihan bulan ini untuk semua rental aktif.
     */
    public function generate()
    {
        Artisan::call('invoices:generate');
        $output = Artisan::output();

        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Proses generate tagihan selesai: ' . trim($output));
    }
}
