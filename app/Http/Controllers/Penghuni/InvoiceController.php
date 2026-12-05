<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Tampilkan semua tagihan milik penghuni yang sedang login.
     */
    public function index(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            abort(403, 'Data profil penghuni tidak ditemukan.');
        }

        $query = Invoice::whereHas('rental', function ($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id);
        })->with(['rental.room', 'payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest('jatuh_tempo')->paginate(10)->withQueryString();

        return view('penghuni.tagihan.index', compact('invoices'));
    }

    /**
     * Tampilkan detail tagihan (pastikan milik penghuni terkait).
     */
    public function show(Invoice $invoice)
    {
        $tenant = Auth::user()->tenant;

        // Cek otorisasi kepemilikan tagihan
        if ($invoice->rental->tenant_id !== $tenant->id) {
            abort(403, 'Anda tidak memiliki hak akses melihat tagihan ini.');
        }

        $invoice->load(['rental.room', 'payments']);

        return view('penghuni.tagihan.show', compact('invoice'));
    }
}
