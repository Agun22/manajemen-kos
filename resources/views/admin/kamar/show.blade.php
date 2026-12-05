<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Detail Kamar {{ $kamar->kode_kamar }}</h2>
                <p class="text-sm text-gray-500 mt-1">Informasi spesifikasi kamar dan riwayat penghuni.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.kamar.edit', $kamar) }}" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                    Edit Kamar
                </a>
                <a href="{{ route('admin.kamar.index') }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Foto Kamar -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col items-center justify-center">
                @if($kamar->foto)
                    <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Kamar {{ $kamar->kode_kamar }}" class="w-full h-64 object-cover rounded-xl border">
                @else
                    <div class="w-full h-64 rounded-xl bg-gray-50 border-2 border-dashed border-gray-200 flex flex-col items-center justify-center text-gray-400">
                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs">Belum ada foto kamar</span>
                    </div>
                @endif
            </div>

            <!-- Detail Spesifikasi -->
            <div class="md:col-span-2 bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <div>
                        <span class="text-xs uppercase font-bold text-gray-400">Kode Kamar</span>
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $kamar->kode_kamar }}</h3>
                    </div>
                    <div>
                        @if($kamar->status === 'kosong')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                ● KOSONG
                            </span>
                        @elseif($kamar->status === 'terisi')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                ● TERISI
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                ● DALAM PERBAIKAN
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 py-4 border-b border-gray-100 text-sm">
                    <div>
                        <span class="text-xs text-gray-400 uppercase font-semibold">Tipe Kamar</span>
                        <p class="font-medium text-gray-800 mt-1">{{ $kamar->tipe }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 uppercase font-semibold">Tarif Sewa</span>
                        <p class="font-bold text-indigo-600 mt-1 text-base">{{ $kamar->harga_formatted }} / bulan</p>
                    </div>
                </div>

                <div class="py-4 text-sm">
                    <span class="text-xs text-gray-400 uppercase font-semibold">Fasilitas Kamar</span>
                    <p class="text-gray-700 mt-1 leading-relaxed">{{ $kamar->fasilitas ?: 'Tidak ada catatan fasilitas khusus.' }}</p>
                </div>
            </div>
        </div>

        <!-- Riwayat Sewa Kamar Ini -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="font-bold text-gray-800">Riwayat Penghuni Kamar</h4>
                <p class="text-xs text-gray-500">Daftar penghuni yang pernah dan sedang menyewa kamar ini.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Nama Penghuni</th>
                            <th class="px-6 py-3">No. HP</th>
                            <th class="px-6 py-3">Tanggal Masuk</th>
                            <th class="px-6 py-3">Tanggal Keluar</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kamar->rentals as $rental)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-semibold text-gray-900">
                                    {{ $rental->tenant->user->name }}
                                </td>
                                <td class="px-6 py-3">{{ $rental->tenant->no_hp }}</td>
                                <td class="px-6 py-3">{{ \Carbon\Carbon::parse($rental->tanggal_masuk)->translatedFormat('d M Y') }}</td>
                                <td class="px-6 py-3">
                                    {{ $rental->tanggal_keluar ? \Carbon\Carbon::parse($rental->tanggal_keluar)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-3">
                                    @if($rental->status === 'aktif')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Sedang Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-400">
                                    Belum ada catatan sewa untuk kamar ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

