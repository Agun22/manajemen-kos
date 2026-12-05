<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Manajemen Kamar
                </h2>
                <p class="text-sm text-gray-500 mt-1">Kelola data seluruh kamar, tipe, tarif sewa, dan status hunian.</p>
            </div>
            <a href="{{ route('admin.kamar.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kamar
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Filter & Search Bar -->
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('admin.kamar.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode kamar, tipe, fasilitas..." class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <select name="status" class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Status Kamar</option>
                        <option value="kosong" {{ request('status') === 'kosong' ? 'selected' : '' }}>Kosong</option>
                        <option value="terisi" {{ request('status') === 'terisi' ? 'selected' : '' }}>Terisi</option>
                        <option value="perbaikan" {{ request('status') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="w-full py-2 px-4 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg">
                        Terapkan Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.kamar.index') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Kamar -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Foto</th>
                            <th class="px-6 py-4">Kode Kamar</th>
                            <th class="px-6 py-4">Tipe</th>
                            <th class="px-6 py-4">Tarif / Bulan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rooms as $room)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    @if($room->foto)
                                        <img src="{{ asset('storage/' . $room->foto) }}" alt="Kamar {{ $room->kode_kamar }}" class="w-12 h-12 object-cover rounded-lg border">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 border flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ $room->kode_kamar }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-medium text-gray-700">{{ $room->tipe }}</span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ $room->harga_formatted }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($room->status === 'kosong')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            ● Kosong
                                        </span>
                                    @elseif($room->status === 'terisi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            ● Terisi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            ● Perbaikan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.kamar.show', $room) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-900">Detail</a>
                                    <a href="{{ route('admin.kamar.edit', $room) }}" class="text-xs font-medium text-amber-600 hover:text-amber-900">Edit</a>
                                    <form action="{{ route('admin.kamar.destroy', $room) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kamar {{ $room->kode_kamar }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-900" {{ $room->status === 'terisi' ? 'disabled' : '' }}>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    Tidak ada data kamar ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($rooms->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $rooms->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

