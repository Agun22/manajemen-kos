<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Dashboard Penghuni
            </h2>
            <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ Auth::user()->name }}! Pantau info sewa kamar dan tagihan Anda di sini.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Informasi Kamar Aktif -->
        @if($activeRental)
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl shadow-md p-6 sm:p-8 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <span class="inline-block px-3 py-1 bg-white/20 text-white rounded-full text-xs font-semibold uppercase tracking-wider mb-3">
                            Kamar Anda Saat Ini
                        </span>
                        <h3 class="text-3xl font-extrabold">Kamar {{ $activeRental->room->kode_kamar }}</h3>
                        <p class="text-indigo-100 text-sm mt-1">
                            Tipe: <strong>{{ $activeRental->room->tipe }}</strong> &bull; Mulai Menempati: {{ \Carbon\Carbon::parse($activeRental->tanggal_masuk)->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-indigo-200 text-xs mt-2 max-w-xl">
                            Fasilitas: {{ $activeRental->room->fasilitas ?: 'Fasilitas standar kos' }}
                        </p>
                    </div>
                    <div class="bg-white/10 p-5 rounded-xl border border-white/20 text-right md:min-w-[200px]">
                        <span class="text-xs text-indigo-200 uppercase font-semibold block">Tarif Sewa Bulanan</span>
                        <span class="text-2xl font-black text-white block mt-1">{{ $activeRental->room->harga_formatted }}</span>
                        <span class="text-[11px] text-indigo-200 mt-1 block">Jatuh tempo tgl 10 setiap bulan</span>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm text-center py-10">
                <p class="text-gray-500">Anda saat ini belum memiliki sewa kamar aktif.</p>
            </div>
        @endif

        <!-- Tagihan Menunggu Pembayaran / Verifikasi -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-gray-800">Tagihan Yang Perlu Diperhatikan</h4>
                    <p class="text-xs text-gray-500">Tagihan berjalan atau yang sedang dalam proses verifikasi.</p>
                </div>
                <a href="{{ route('penghuni.tagihan.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                    Semua Tagihan &rarr;
                </a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($tagihanAktif as $inv)
                    <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50 transition">
                        <div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-gray-900 text-base">Periode {{ $inv->periode_label }}</span>
                                @if($inv->status === 'menunggu_verifikasi')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Menunggu Verifikasi Admin
                                    </span>
                                @elseif($inv->status === 'terlambat')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        Lewat Jatuh Tempo
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                        Belum Dibayar
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Batas Akhir Pembayaran: <strong class="{{ $inv->status === 'terlambat' ? 'text-rose-600' : 'text-gray-700' }}">{{ \Carbon\Carbon::parse($inv->jatuh_tempo)->translatedFormat('d F Y') }}</strong>
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="text-lg font-bold text-gray-900">{{ $inv->jumlah_formatted }}</span>
                            @if($inv->status === 'belum_bayar' || $inv->status === 'terlambat')
                                <a href="{{ route('penghuni.pembayaran.create', $inv) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                    Bayar Sekarang &rarr;
                                </a>
                            @else
                                <a href="{{ route('penghuni.tagihan.show', $inv) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg">
                                    Lihat Status
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">
                        🎉 Selamat! Tidak ada tunggakan tagihan saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Riwayat Pembayaran Terakhir -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-gray-800">Riwayat Pembayaran Terbaru</h4>
                </div>
                <a href="{{ route('penghuni.riwayat') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                    Lihat Riwayat Lengkap &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Periode Tagihan</th>
                            <th class="px-6 py-3">Metode</th>
                            <th class="px-6 py-3">Nominal</th>
                            <th class="px-6 py-3">Status Verifikasi</th>
                            <th class="px-6 py-3 text-right">Kwitansi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentPayments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">{{ \Carbon\Carbon::parse($payment->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                                <td class="px-6 py-3 font-medium text-gray-900">{{ $payment->invoice->periode_label }}</td>
                                <td class="px-6 py-3 uppercase text-xs font-semibold">{{ $payment->metode }}</td>
                                <td class="px-6 py-3 font-bold text-gray-900">{{ $payment->invoice->jumlah_formatted }}</td>
                                <td class="px-6 py-3">
                                    @if($payment->status_verifikasi === 'diterima')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Diterima</span>
                                    @elseif($payment->status_verifikasi === 'ditolak')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Ditolak</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-right">
                                    @if($payment->status_verifikasi === 'diterima')
                                        <a href="{{ route('penghuni.kwitansi.pdf', $payment) }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                                            Unduh PDF
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-6 text-center text-gray-400">
                                    Belum ada transaksi pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

