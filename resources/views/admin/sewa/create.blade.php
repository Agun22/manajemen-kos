<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Catat Penghuni Masuk (Sewa Kamar)</h2>
                <p class="text-sm text-gray-500 mt-1">Pilih penghuni dan kamar kosong yang akan ditempati.</p>
            </div>
            <a href="{{ route('admin.sewa.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-100 shadow-sm">
            <form action="{{ route('admin.sewa.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Pilih Penghuni -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Pilih Penghuni <span class="text-rose-500">*</span></label>
                    <select name="tenant_id" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('tenant_id') border-rose-500 @enderror" required>
                        <option value="">-- Pilih Penghuni Yang Belum Memiliki Kamar --</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                                {{ $tenant->user->name }} &bull; HP: {{ $tenant->no_hp }} &bull; KTP: {{ $tenant->no_ktp }}
                            </option>
                        @endforeach
                    </select>
                    @if($tenants->isEmpty())
                        <p class="mt-1 text-xs text-amber-600">
                            Semua penghuni yang terdaftar saat ini sudah memiliki kamar sewa aktif. 
                            <a href="{{ route('admin.penghuni.create') }}" class="underline font-semibold">Tambah penghuni baru di sini</a>.
                        </p>
                    @endif
                    @error('tenant_id')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pilih Kamar Kosong -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Pilih Kamar Kosong <span class="text-rose-500">*</span></label>
                    <select name="room_id" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('room_id') border-rose-500 @enderror" required>
                        <option value="">-- Hanya Kamar Berstatus Kosong --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                Kamar {{ $room->kode_kamar }} &bull; Tipe: {{ $room->tipe }} &bull; {{ $room->harga_formatted }}/bulan
                            </option>
                        @endforeach
                    </select>
                    @if($rooms->isEmpty())
                        <p class="mt-1 text-xs text-rose-600">
                            Tidak ada kamar kosong yang tersedia saat ini.
                        </p>
                    @endif
                    @error('room_id')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Masuk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Tanggal Masuk / Mulai Menempati <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('tanggal_masuk') border-rose-500 @enderror" required>
                    <p class="text-xs text-gray-500 mt-1">Setelah disimpan, status kamar akan otomatis berubah menjadi "TERISI".</p>
                    @error('tanggal_masuk')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.sewa.index') }}" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm" {{ $rooms->isEmpty() || $tenants->isEmpty() ? 'disabled' : '' }}>
                        Simpan & Masukkan Penghuni
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

