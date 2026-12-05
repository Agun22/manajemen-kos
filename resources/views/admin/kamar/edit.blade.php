<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Edit Kamar {{ $kamar->kode_kamar }}</h2>
                <p class="text-sm text-gray-500 mt-1">Perbarui rincian spesifikasi atau status kamar.</p>
            </div>
            <a href="{{ route('admin.kamar.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-100 shadow-sm">
            <form action="{{ route('admin.kamar.update', $kamar) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Kode Kamar <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_kamar" value="{{ old('kode_kamar', $kamar->kode_kamar) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('kode_kamar') border-rose-500 @enderror" required>
                        @error('kode_kamar')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Tipe Kamar <span class="text-rose-500">*</span></label>
                        <input type="text" name="tipe" value="{{ old('tipe', $kamar->tipe) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('tipe') border-rose-500 @enderror" required>
                        @error('tipe')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Tarif Sewa Per Bulan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" name="harga_per_bulan" value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}" min="1" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('harga_per_bulan') border-rose-500 @enderror" required>
                        @error('harga_per_bulan')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Status Kamar <span class="text-rose-500">*</span></label>
                        <select name="status" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('status') border-rose-500 @enderror" required>
                            <option value="kosong" {{ old('status', $kamar->status) === 'kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="terisi" {{ old('status', $kamar->status) === 'terisi' ? 'selected' : '' }}>Terisi</option>
                            <option value="perbaikan" {{ old('status', $kamar->status) === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Fasilitas Kamar</label>
                    <textarea name="fasilitas" rows="3" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('fasilitas') border-rose-500 @enderror">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                    @error('fasilitas')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Foto Kamar</label>
                    @if($kamar->foto)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto Kamar" class="w-32 h-32 object-cover rounded-lg border">
                            <p class="text-xs text-gray-400 mt-1">Foto saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah foto (Format JPG, PNG, WEBP, Maks 2MB).</p>
                    @error('foto')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.kamar.index') }}" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

