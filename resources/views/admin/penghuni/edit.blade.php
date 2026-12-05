<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Edit Data Penghuni</h2>
                <p class="text-sm text-gray-500 mt-1">Perbarui data profil dan identitas {{ $penghuni->user->name }}.</p>
            </div>
            <a href="{{ route('admin.penghuni.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-100 shadow-sm">
            <form action="{{ route('admin.penghuni.update', $penghuni) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="border-b border-gray-100 pb-4">
                    <h3 class="text-base font-bold text-gray-800">Akun Login Penghuni</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $penghuni->user->name) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-rose-500 @enderror" required>
                        @error('name')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $penghuni->user->email) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-rose-500 @enderror" required>
                        @error('email')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-rose-500 @enderror">
                    <p class="text-xs text-gray-400 mt-1">Isi minimal 8 karakter jika ingin mereset password penghuni.</p>
                    @error('password')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-b border-gray-100 pt-4 pb-2">
                    <h3 class="text-base font-bold text-gray-800">Data Identitas Penghuni</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">No. Handphone <span class="text-rose-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $penghuni->no_hp) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('no_hp') border-rose-500 @enderror" required>
                        @error('no_hp')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700">No. KTP / NIK <span class="text-rose-500">*</span></label>
                        <input type="text" name="no_ktp" value="{{ old('no_ktp', $penghuni->no_ktp) }}" maxlength="16" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('no_ktp') border-rose-500 @enderror" required>
                        @error('no_ktp')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Kontak Darurat <span class="text-rose-500">*</span></label>
                    <input type="text" name="kontak_darurat" value="{{ old('kontak_darurat', $penghuni->kontak_darurat) }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('kontak_darurat') border-rose-500 @enderror" required>
                    @error('kontak_darurat')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Alamat Asal <span class="text-rose-500">*</span></label>
                    <textarea name="alamat_asal" rows="3" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('alamat_asal') border-rose-500 @enderror" required>{{ old('alamat_asal', $penghuni->alamat_asal) }}</textarea>
                    @error('alamat_asal')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.penghuni.index') }}" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50">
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

