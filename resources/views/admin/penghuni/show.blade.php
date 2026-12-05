<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Detail Penghuni: {{ $penghuni->user->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Informasi lengkap profil, kontak darurat, dan riwayat sewa.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.penghuni.edit', $penghuni) }}" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                    Edit Data
                </a>
                <a href="{{ route('admin.penghuni.index') }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Informasi Profil Penghuni -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">Biodata & Kontak</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Nama Lengkap</span>
                    <p class="font-bold text-gray-900 mt-1">{{ $penghuni->user->name }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Alamat Email</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $penghuni->user->email }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Nomor Handphone</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $penghuni->no_hp }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Nomor KTP / NIK</span>
                    <p class="font-mono text-gray-800 mt-1">{{ $penghuni->no_ktp }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Kontak Darurat</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $penghuni->kontak_darurat }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Alamat Asal</span>
                    <p class="text-gray-700 mt-1">{{ $penghuni->alamat_asal }}</p>
                </div>
            </div>
        </div>

        <!-- Riwayat Sewa Kamar -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="font-bold text-gray-800">Riwayat Sewa Kamar</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Kamar</th>
                            <th class="px-6 py-3">Tarif Sewa</th>
                            <th class="px-6 py-3">Tanggal Masuk</th>
                            <th class="px-6 py-3">Tanggal Keluar</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($penghuni->rentals as $rental)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-bold text-gray-900">
                                    {{ $rental->room->kode_kamar }} ({{ $rental->room->tipe }})
                                </td>
                                <td class="px-6 py-3">{{ $rental->room->harga_formatted }} / bln</td>
                                <td class="px-6 py-3">{{ \Carbon\Carbon::parse($rental->tanggal_masuk)->translatedFormat('d F Y') }}</td>
                                <td class="px-6 py-3">
                                    {{ $rental->tanggal_keluar ? \Carbon\Carbon::parse($rental->tanggal_keluar)->translatedFormat('d F Y') : 'Saat Ini' }}
                                </td>
                                <td class="px-6 py-3">
                                    @if($rental->status === 'aktif')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-400">
                                    Belum ada data sewa kamar untuk penghuni ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

