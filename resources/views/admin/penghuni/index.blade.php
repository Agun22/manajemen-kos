<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Data Penghuni Kos
                </h2>
                <p class="text-sm text-gray-500 mt-1">Kelola data penyewa, kontak darurat, serta status sewa kamar.</p>
            </div>
            <a href="{{ route('admin.penghuni.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Tambah Penghuni
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Pencarian -->
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('admin.penghuni.index') }}" class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama penghuni, email, no HP, atau no KTP..." class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="py-2 px-5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.penghuni.index') }}" class="py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg flex items-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Penghuni -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Kontak / Email</th>
                            <th class="px-6 py-4">No. KTP</th>
                            <th class="px-6 py-4">Kamar Aktif</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($tenants as $tenant)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $tenant->user->name }}</div>
                                    <div class="text-xs text-gray-400">Kontak Darurat: {{ $tenant->kontak_darurat }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-800">{{ $tenant->no_hp }}</div>
                                    <div class="text-xs text-gray-400">{{ $tenant->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-700">
                                    {{ $tenant->no_ktp }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($tenant->activeRental)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800">
                                            Kamar {{ $tenant->activeRental->room->kode_kamar }} ({{ $tenant->activeRental->room->tipe }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            Tidak Ada Sewa Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.penghuni.show', $tenant) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-900">Detail</a>
                                    <a href="{{ route('admin.penghuni.edit', $tenant) }}" class="text-xs font-medium text-amber-600 hover:text-amber-900">Edit</a>
                                    <form action="{{ route('admin.penghuni.destroy', $tenant) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus penghuni {{ $tenant->user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-900" {{ $tenant->activeRental ? 'disabled title="Penghuni masih aktif menyewa"' : '' }}>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                    Tidak ada data penghuni ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tenants->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $tenants->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

