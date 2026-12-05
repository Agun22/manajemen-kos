<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penghuni\PaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Tampilkan riwayat pembayaran milik penghuni.
     */
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            abort(403, 'Data profil penghuni tidak ditemukan.');
        }

        $payments = Payment::whereHas('invoice.rental', function ($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id);
        })->with(['invoice.rental.room'])
          ->latest('tanggal_bayar')
          ->paginate(10);

        return view('penghuni.pembayaran.riwayat', compact('payments'));
    }

    /**
     * Form upload bukti pembayaran untuk invoice tertentu.
     */
    public function create(Invoice $invoice)
    {
        $tenant = Auth::user()->tenant;

        // Otorisasi kepemilikan tagihan
        if ($invoice->rental->tenant_id !== $tenant->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        // Cek jika status invoice sudah lunas atau masih verifikasi
        if ($invoice->status === 'lunas') {
            return redirect()->route('penghuni.tagihan.show', $invoice)
                ->with('error', 'Tagihan ini sudah lunas.');
        }

        if ($invoice->status === 'menunggu_verifikasi') {
            return redirect()->route('penghuni.tagihan.show', $invoice)
                ->with('warning', 'Pembayaran sedang menunggu verifikasi oleh pemilik kos.');
        }

        $invoice->load(['rental.room']);

        return view('penghuni.pembayaran.create', compact('invoice'));
    }

    /**
     * Simpan bukti pembayaran dari penghuni.
     */
    public function store(PaymentRequest $request, Invoice $invoice)
    {
        $tenant = Auth::user()->tenant;

        if ($invoice->rental->tenant_id !== $tenant->id) {
            abort(403, 'Akses ditolak.');
        }

        DB::transaction(function () use ($request, $invoice) {
            $buktiPath = null;
            if ($request->hasFile('bukti_transfer')) {
                $buktiPath = $request->file('bukti_transfer')->store('bukti_bayar', 'public');
            }

            Payment::create([
                'invoice_id'        => $invoice->id,
                'tanggal_bayar'     => $request->tanggal_bayar,
                'metode'            => $request->metode,
                'bukti_transfer'    => $buktiPath,
                'status_verifikasi' => 'menunggu',
                'catatan'           => null,
            ]);

            // Ubah status invoice menjadi menunggu_verifikasi
            $invoice->update([
                'status' => 'menunggu_verifikasi',
            ]);
        });

        return redirect()->route('penghuni.tagihan.show', $invoice)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Harap tunggu verifikasi dari pemilik kos.');
    }

    /**
     * Cetak kwitansi pembayaran milik penghuni sendiri.
     */
    public function kwitansiPdf(Payment $payment)
    {
        $tenant = Auth::user()->tenant;

        // Validasi kepemilikan pembayaran
        if ($payment->invoice->rental->tenant_id !== $tenant->id) {
            abort(403, 'Akses ditolak.');
        }

        if ($payment->status_verifikasi !== 'diterima') {
            abort(403, 'Kwitansi hanya tersedia untuk pembayaran yang telah diterima.');
        }

        $payment->load(['invoice.rental.tenant.user', 'invoice.rental.room']);

        $pdf = Pdf::loadView('pdf.kwitansi', compact('payment'))
            ->setPaper('a5', 'landscape');

        return $pdf->download("kwitansi-{$payment->id}.pdf");
    }
}
