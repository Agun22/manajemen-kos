<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Detail Tagihan: {{ $invoice->periode_label }}</h2>
                <p class="text-sm text-gray-500 mt-1">Kamar {{ $invoice->rental->room->kode_kamar }} &bull; Jatuh tempo {{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->translatedFormat('d F Y') }}</p>
            </div>
            <a href="{{ route('penghuni.tagihan.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Status Card -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-100">
                <div>
                    <span class="text-xs uppercase font-bold text-gray-400">Total Nominal Tagihan</span>
                    <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $invoice->jumlah_formatted }}</h3>
                </div>
                <div>
                    @if($invoice->status === 'lunas')
                        <span class="px-4 py-2 rounded-full text-sm font-bold bg-emerald-100 text-emerald-800 inline-block">
                            ✓ LUNAS
                        </span>
                    @elseif($invoice->status === 'menunggu_verifikasi')
                        <span class="px-4 py-2 rounded-full text-sm font-bold bg-amber-100 text-amber-800 inline-block">
                            ⏳ MENUNGGU VERIFIKASI PEMILIK
                        </span>
                    @elseif($invoice->status === 'terlambat')
                        <span class="px-4 py-2 rounded-full text-sm font-bold bg-rose-100 text-rose-800 inline-block">
                            ⚠ LEWAT JATUH TEMPO
                        </span>
                    @else
                        <span class="px-4 py-2 rounded-full text-sm font-bold bg-gray-100 text-gray-700 inline-block">
                            BELUM BAYAR
                        </span>
                    @endif
                </div>
            </div>

            <!-- Petunjuk Rekening Pembayaran jika belum lunas -->
            @if($invoice->status !== 'lunas')
                <div class="mt-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <h4 class="font-bold text-sm text-gray-800 mb-2">Informasi Rekening Pembayaran</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Silakan lakukan pembayaran melalui transfer bank ke rekening berikut atau tunai langsung ke pengelola kos:
                    </p>
                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="p-3 bg-white rounded-lg border border-gray-200">
                            <span class="text-gray-400 block font-semibold">BANK BCA</span>
                            <span class="font-mono font-bold text-sm text-gray-900 block mt-1">123-456-7890</span>
                            <span class="text-gray-600 block mt-0.5">a.n. Pemilik Kos</span>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-gray-200">
                            <span class="text-gray-400 block font-semibold">BANK MANDIRI</span>
                            <span class="font-mono font-bold text-sm text-gray-900 block mt-1">987-65-4321-000</span>
                            <span class="text-gray-600 block mt-0.5">a.n. Pemilik Kos</span>
                        </div>
                    </div>
                </div>

                @if($invoice->status !== 'menunggu_verifikasi')
                    <div class="mt-6 text-right">
                        <a href="{{ route('penghuni.pembayaran.create', $invoice) }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-lg shadow-sm transition">
                            Unggah Bukti Pembayaran &rarr;
                        </a>
                    </div>
                @endif
            @endif
        </div>

        <!-- Riwayat Pembayaran Tagihan Ini -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="font-bold text-gray-800">Riwayat Transaksi Tagihan Ini</h4>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($invoice->payments as $payment)
                    <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-900">Pembayaran #{{ $payment->id }}</span>
                                <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase {{ $payment->metode === 'transfer' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $payment->metode }}
                                </span>
                                @if($payment->status_verifikasi === 'diterima')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Diterima</span>
                                @elseif($payment->status_verifikasi === 'ditolak')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu Verifikasi</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">
                                Tanggal Bayar: {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->translatedFormat('d F Y') }}
                            </p>
                            @if($payment->catatan)
                                <p class="text-xs text-gray-600 bg-gray-50 p-2 rounded border border-gray-200 mt-2">
                                    <strong>Catatan Pengelola:</strong> {{ $payment->catatan }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-4">
                            @if($payment->bukti_transfer)
                                <a href="{{ asset('storage/' . $payment->bukti_transfer) }}" target="_blank" class="text-xs text-indigo-600 hover:underline font-semibold">
                                    Lihat Bukti Foto
                                </a>
                            @endif

                            @if($payment->status_verifikasi === 'diterima')
                                <a href="{{ route('penghuni.kwitansi.pdf', $payment) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shadow-sm">
                                    Unduh Kwitansi PDF
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">
                        Belum ada riwayat pembayaran yang diajukan untuk tagihan ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

