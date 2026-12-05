<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Detail Kontrak Sewa #{{ $sewa->id }}</h2>
                <p class="text-sm text-gray-500 mt-1">Kamar {{ $sewa->room->kode_kamar }} - Penghuni: {{ $sewa->tenant->user->name }}</p>
            </div>
            <div class="flex items-center gap-2">
                @if($sewa->status === 'aktif')
                    <form action="{{ route('admin.sewa.selesai', $sewa) }}" method="POST" onsubmit="return confirm('Selesaikan kontrak sewa ini? Status kamar akan kembali KOSONG.')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                            Checkout / Selesai Sewa
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.sewa.index') }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Rincian Kontrak Sewa -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">Informasi Kamar & Tarif</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kode & Tipe Kamar:</span>
                        <span class="font-bold text-gray-900">{{ $sewa->room->kode_kamar }} ({{ $sewa->room->tipe }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga Sewa Bulanan:</span>
                        <span class="font-bold text-indigo-600">{{ $sewa->room->harga_formatted }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status Kontrak:</span>
                        <span>
                            @if($sewa->status === 'aktif')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif Menempati</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Selesai (Keluar)</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal Masuk:</span>
                        <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($sewa->tanggal_masuk)->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal Keluar:</span>
                        <span class="font-medium text-gray-800">{{ $sewa->tanggal_keluar ? \Carbon\Carbon::parse($sewa->tanggal_keluar)->translatedFormat('d F Y') : 'Masih Berlangsung' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">Informasi Penyewa</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama Penyewa:</span>
                        <span class="font-bold text-gray-900">{{ $sewa->tenant->user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Email:</span>
                        <span class="font-medium text-gray-800">{{ $sewa->tenant->user->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">No. Handphone:</span>
                        <span class="font-medium text-gray-800">{{ $sewa->tenant->no_hp }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">No. KTP:</span>
                        <span class="font-mono text-gray-800">{{ $sewa->tenant->no_ktp }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kontak Darurat:</span>
                        <span class="font-medium text-gray-800">{{ $sewa->tenant->kontak_darurat }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Tagihan Kontrak Ini -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-gray-800">Daftar Tagihan Bulanan</h4>
                    <p class="text-xs text-gray-500">Semua tagihan yang diterbitkan untuk sewa kamar ini.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Periode</th>
                            <th class="px-6 py-3">Jatuh Tempo</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($sewa->invoices as $invoice)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-semibold text-gray-900">{{ $invoice->periode_label }}</td>
                                <td class="px-6 py-3">{{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->translatedFormat('d M Y') }}</td>
                                <td class="px-6 py-3 font-bold text-gray-900">{{ $invoice->jumlah_formatted }}</td>
                                <td class="px-6 py-3">
                                    @if($invoice->status === 'lunas')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Lunas</span>
                                    @elseif($invoice->status === 'menunggu_verifikasi')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu Verifikasi</span>
                                    @elseif($invoice->status === 'terlambat')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Terlambat</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">Belum Bayar</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('admin.tagihan.show', $invoice) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900">
                                        Lihat Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-400">
                                    Belum ada tagihan untuk kontrak sewa ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

