<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Menampilkan daftar konfirmasi pembayaran masuk.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['invoice.rental.tenant.user', 'invoice.rental.room']);

        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        } else {
            // Default tampilkan yang menunggu verifikasi terlebih dahulu
            $query->orderByRaw("FIELD(status_verifikasi, 'menunggu', 'diterima', 'ditolak')");
        }

        $payments = $query->latest('tanggal_bayar')->paginate(10)->withQueryString();

        return view('admin.pembayaran.index', compact('payments'));
    }

    /**
     * Verifikasi terima pembayaran: Ubah payment jadi diterima dan invoice jadi lunas.
     */
    public function terima(Request $request, Payment $payment)
    {
        DB::transaction(function () use ($payment, $request) {
            $payment->update([
                'status_verifikasi' => 'diterima',
                'catatan'           => $request->input('catatan', 'Pembayaran telah diverifikasi dan diterima.'),
            ]);

            // Set invoice terkait menjadi lunas
            $payment->invoice->update([
                'status' => 'lunas',
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil diterima dan status tagihan kini Lunas.');
    }

    /**
     * Verifikasi tolak pembayaran: Ubah payment jadi ditolak dan kembalikan status invoice.
     */
    public function tolak(Request $request, Payment $payment)
    {
        $request->validate([
            'catatan' => 'required|string|max:255',
        ], [
            'catatan.required' => 'Catatan/alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($payment, $request) {
            $payment->update([
                'status_verifikasi' => 'ditolak',
                'catatan'           => $request->catatan,
            ]);

            // Kembalikan status invoice ke belum_bayar atau terlambat sesuai jatuh tempo
            $invoice = $payment->invoice;
            $newStatus = now()->gt($invoice->jatuh_tempo) ? 'terlambat' : 'belum_bayar';
            $invoice->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Pembayaran ditolak. Catatan penolakan telah diteruskan ke penghuni.');
    }
}
