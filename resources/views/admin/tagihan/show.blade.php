<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Detail Tagihan: {{ $invoice->periode_label }}</h2>
                <p class="text-sm text-gray-500 mt-1">Kamar {{ $invoice->rental->room->kode_kamar }} &bull; Penghuni: {{ $invoice->rental->tenant->user->name }}</p>
            </div>
            <a href="{{ route('admin.tagihan.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                &larr; Kembali ke Daftar Tagihan
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Rincian Tagihan -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div>
                    <span class="text-xs uppercase font-bold text-gray-400">Periode Tagihan</span>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ $invoice->periode_label }}</h3>
                </div>
                <div>
                    @if($invoice->status === 'lunas')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">● LUNAS</span>
                    @elseif($invoice->status === 'menunggu_verifikasi')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">● MENUNGGU VERIFIKASI</span>
                    @elseif($invoice->status === 'terlambat')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">● TERLAMBAT</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">● BELUM BAYAR</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 pt-4 text-sm">
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Nominal Tagihan</span>
                    <p class="text-xl font-extrabold text-indigo-600 mt-1">{{ $invoice->jumlah_formatted }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Jatuh Tempo</span>
                    <p class="font-medium text-gray-800 mt-1">{{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->translatedFormat('d F Y') }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Kamar</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $invoice->rental->room->kode_kamar }} ({{ $invoice->rental->room->tipe }})</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Penghuni / Kontak</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $invoice->rental->tenant->user->name }} ({{ $invoice->rental->tenant->no_hp }})</p>
                </div>
            </div>
        </div>

        <!-- Riwayat / Konfirmasi Pembayaran Tagihan Ini -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="font-bold text-gray-800">Riwayat Pengajuan Pembayaran</h4>
                <p class="text-xs text-gray-500">Bukti transfer atau pencatatan tunai dari penghuni untuk tagihan ini.</p>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($invoice->payments as $payment)
                    <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-6 hover:bg-gray-50 transition">
                        <div class="space-y-2">
                            <div class="flex items-center gap-3">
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
                                <p class="text-xs text-gray-600 bg-gray-50 p-2 rounded border border-gray-200">
                                    <strong>Catatan:</strong> {{ $payment->catatan }}
                                </p>
                            @endif
                        </div>

                        <!-- Bukti Transfer -->
                        <div class="flex items-center gap-4">
                            @if($payment->bukti_transfer)
                                <div>
                                    <a href="{{ asset('storage/' . $payment->bukti_transfer) }}" target="_blank" class="block group text-center">
                                        <img src="{{ asset('storage/' . $payment->bukti_transfer) }}" alt="Bukti Transfer" class="w-16 h-16 object-cover rounded-lg border group-hover:opacity-80 transition">
                                        <span class="text-[10px] text-indigo-600 font-medium underline mt-1 block">Lihat Foto</span>
                                    </a>
                                </div>
                            @endif

                            <!-- Aksi jika status masih menunggu -->
                            @if($payment->status_verifikasi === 'menunggu')
                                <div class="flex flex-col gap-2">
                                    <form action="{{ route('admin.pembayaran.terima', $payment) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm">
                                            ✓ Terima Pembayaran
                                        </button>
                                    </form>

                                    <!-- Form Tolak -->
                                    <form action="{{ route('admin.pembayaran.tolak', $payment) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex gap-1">
                                            <input type="text" name="catatan" placeholder="Alasan tolak..." class="text-xs rounded border-gray-300 py-1 px-2 focus:ring-rose-500" required>
                                            <button type="submit" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded shadow-sm">
                                                ✕ Tolak
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @elseif($payment->status_verifikasi === 'diterima')
                                <a href="{{ route('admin.kwitansi.pdf', $payment) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Unduh Kwitansi (PDF)
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">
                        Belum ada riwayat pengajuan pembayaran dari penghuni.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

