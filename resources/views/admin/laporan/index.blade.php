<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Laporan Keuangan & Tagihan
                </h2>
                <p class="text-sm text-gray-500 mt-1">Rekap pemasukan dan status piutang sewa kos per periode bulanan.</p>
            </div>
            <a href="{{ route('admin.laporan.pdf', ['periode' => $bulanTerpilih]) }}" class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export PDF Periode Ini
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Filter Periode Bulan -->
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-col sm:flex-row gap-4 items-center">
                <label class="text-sm font-semibold text-gray-700 shrink-0">Pilih Periode Laporan:</label>
                <select name="periode" class="text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 w-full sm:w-64">
                    @foreach($periodes as $p)
                        <option value="{{ $p }}" {{ $bulanTerpilih === $p ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($p . '-01')->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="w-full sm:w-auto py-2 px-5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg">
                    Tampilkan Rekap
                </button>
            </form>
        </div>

        <!-- Ringkasan Angka Laporan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Tagihan Diterbitkan</span>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-2">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h3>
                <p class="text-xs text-gray-400 mt-1">Periode {{ \Carbon\Carbon::parse($bulanTerpilih . '-01')->translatedFormat('F Y') }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Total Pemasukan Lunas</span>
                <h3 class="text-2xl font-extrabold text-emerald-600 mt-2">Rp {{ number_format($totalLunas, 0, ',', '.') }}</h3>
                <p class="text-xs text-emerald-600/70 mt-1">Telah diterima pengelola kos</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <span class="text-xs font-semibold uppercase tracking-wider text-rose-600">Sisa Piutang / Tunggakan</span>
                <h3 class="text-2xl font-extrabold text-rose-600 mt-2">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</h3>
                <p class="text-xs text-rose-600/70 mt-1">Belum dibayar atau jatuh tempo</p>
            </div>
        </div>

        <!-- Tabel Detail Laporan -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="font-bold text-gray-800">Rincian Per Kamar - Periode {{ \Carbon\Carbon::parse($bulanTerpilih . '-01')->translatedFormat('F Y') }}</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Kamar</th>
                            <th class="px-6 py-4">Penghuni</th>
                            <th class="px-6 py-4">Jatuh Tempo</th>
                            <th class="px-6 py-4 text-right">Nominal</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($invoices as $inv)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ $inv->rental->room->kode_kamar }} ({{ $inv->rental->room->tipe }})
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $inv->rental->tenant->user->name }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($inv->jatuh_tempo)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">
                                    {{ $inv->jumlah_formatted }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($inv->status === 'lunas')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Lunas
                                        </span>
                                    @elseif($inv->status === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($inv->status === 'terlambat')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                    Tidak ada data tagihan pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

