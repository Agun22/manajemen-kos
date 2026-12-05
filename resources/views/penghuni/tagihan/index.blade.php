<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Daftar Tagihan Saya
            </h2>
            <p class="text-sm text-gray-500 mt-1">Riwayat seluruh tagihan sewa kamar kos Anda dari waktu ke waktu.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Filter Status -->
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('penghuni.tagihan.index') }}" class="flex gap-4">
                <select name="status" class="text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status Tagihan</option>
                    <option value="belum_bayar" {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
                <button type="submit" class="py-2 px-5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg">
                    Filter
                </button>
                @if(request('status'))
                    <a href="{{ route('penghuni.tagihan.index') }}" class="py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg flex items-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Tagihan -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Periode</th>
                            <th class="px-6 py-4">Kamar</th>
                            <th class="px-6 py-4">Jatuh Tempo</th>
                            <th class="px-6 py-4">Jumlah Tagihan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($invoices as $inv)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ $inv->periode_label }}
                                </td>
                                <td class="px-6 py-4">
                                    Kamar {{ $inv->rental->room->kode_kamar }} ({{ $inv->rental->room->tipe }})
                                </td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($inv->jatuh_tempo)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ $inv->jumlah_formatted }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($inv->status === 'lunas')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            ● Lunas
                                        </span>
                                    @elseif($inv->status === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            ● Menunggu Verifikasi
                                        </span>
                                    @elseif($inv->status === 'terlambat')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            ● Terlambat
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            ● Belum Bayar
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('penghuni.tagihan.show', $inv) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900">
                                        Rincian
                                    </a>
                                    @if($inv->status === 'belum_bayar' || $inv->status === 'terlambat')
                                        <a href="{{ route('penghuni.pembayaran.create', $inv) }}" class="inline-block px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded shadow-sm">
                                            Bayar
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    Tidak ada data tagihan ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($invoices->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $invoices->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

