<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Riwayat Pembayaran Kos
            </h2>
            <p class="text-sm text-gray-500 mt-1">Daftar semua bukti pembayaran yang pernah Anda kirimkan beserta status verifikasinya.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">No. Transaksi</th>
                            <th class="px-6 py-4">Tanggal Bayar</th>
                            <th class="px-6 py-4">Periode Tagihan</th>
                            <th class="px-6 py-4">Nominal</th>
                            <th class="px-6 py-4">Metode</th>
                            <th class="px-6 py-4">Status Verifikasi</th>
                            <th class="px-6 py-4 text-right">Kwitansi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-mono text-xs text-gray-700">
                                    #PAY-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $payment->invoice->periode_label }} (Kamar {{ $payment->invoice->rental->room->kode_kamar }})
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ $payment->invoice->jumlah_formatted }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold uppercase {{ $payment->metode === 'transfer' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $payment->metode }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($payment->status_verifikasi === 'diterima')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            ● Diterima
                                        </span>
                                    @elseif($payment->status_verifikasi === 'ditolak')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            ● Ditolak
                                        </span>
                                        @if($payment->catatan)
                                            <p class="text-[11px] text-gray-500 mt-1">Alasan: "{{ $payment->catatan }}"</p>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            ● Menunggu Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($payment->status_verifikasi === 'diterima')
                                        <a href="{{ route('penghuni.kwitansi.pdf', $payment) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shadow-sm">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Kwitansi PDF
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                    Belum ada data riwayat pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

