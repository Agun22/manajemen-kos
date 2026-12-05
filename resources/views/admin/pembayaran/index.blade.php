<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Verifikasi Pembayaran
                </h2>
                <p class="text-sm text-gray-500 mt-1">Periksa bukti transfer dan verifikasi pelunasan tagihan kos penghuni.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Filter Status -->
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="flex gap-4">
                <select name="status" class="text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status Verifikasi</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima (Lunas)</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="py-2 px-5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg">
                    Filter
                </button>
                @if(request('status'))
                    <a href="{{ route('admin.pembayaran.index') }}" class="py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg flex items-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Pembayaran -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Penghuni / Kamar</th>
                            <th class="px-6 py-4">Periode & Nominal</th>
                            <th class="px-6 py-4">Tgl & Metode</th>
                            <th class="px-6 py-4">Bukti Transfer</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $payment->invoice->rental->tenant->user->name }}</div>
                                    <div class="text-xs text-indigo-600 font-semibold">Kamar {{ $payment->invoice->rental->room->kode_kamar }} ({{ $payment->invoice->rental->room->tipe }})</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-800">{{ $payment->invoice->periode_label }}</div>
                                    <div class="text-xs font-bold text-gray-900">{{ $payment->invoice->jumlah_formatted }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>{{ \Carbon\Carbon::parse($payment->tanggal_bayar)->translatedFormat('d M Y') }}</div>
                                    <span class="inline-block px-2 py-0.5 mt-1 rounded text-[11px] font-semibold uppercase {{ $payment->metode === 'transfer' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $payment->metode }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($payment->bukti_transfer)
                                        <a href="{{ asset('storage/' . $payment->bukti_transfer) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-indigo-600 font-semibold hover:underline">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Tanpa lampiran</span>
                                    @endif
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
                                            <div class="text-[11px] text-gray-500 mt-0.5">"{{ $payment->catatan }}"</div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            ● Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($payment->status_verifikasi === 'menunggu')
                                        <div class="flex items-center justify-end gap-2">
                                            <form action="{{ route('admin.pembayaran.terima', $payment) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded shadow-sm">
                                                    Terima
                                                </button>
                                            </form>
                                            <button type="button" onclick="document.getElementById('modal-tolak-{{ $payment->id }}').classList.remove('hidden')" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded shadow-sm">
                                                Tolak
                                            </button>
                                        </div>

                                        <!-- Modal Catatan Tolak -->
                                        <div id="modal-tolak-{{ $payment->id }}" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
                                            <div class="bg-white rounded-xl max-w-sm w-full p-6 text-left space-y-4">
                                                <h4 class="font-bold text-gray-900">Alasan Penolakan Pembayaran</h4>
                                                <form action="{{ route('admin.pembayaran.tolak', $payment) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Alasan:</label>
                                                        <textarea name="catatan" rows="3" placeholder="Contoh: Bukti buram, nominal transfer tidak sesuai..." class="w-full text-sm rounded-lg border-gray-300 focus:ring-rose-500 focus:border-rose-500" required></textarea>
                                                    </div>
                                                    <div class="flex justify-end gap-2">
                                                        <button type="button" onclick="document.getElementById('modal-tolak-{{ $payment->id }}').classList.add('hidden')" class="px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-lg text-gray-700">
                                                            Batal
                                                        </button>
                                                        <button type="submit" class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg shadow-sm">
                                                            Kirim Penolakan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @elseif($payment->status_verifikasi === 'diterima')
                                        <a href="{{ route('admin.kwitansi.pdf', $payment) }}" class="inline-flex items-center px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-semibold rounded border border-gray-300">
                                            PDF Kwitansi
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    Belum ada catatan konfirmasi pembayaran masuk.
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

