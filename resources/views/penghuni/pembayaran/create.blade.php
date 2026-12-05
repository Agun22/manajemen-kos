<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Konfirmasi Pembayaran Tagihan</h2>
                <p class="text-sm text-gray-500 mt-1">Periode {{ $invoice->periode_label }} &bull; Tagihan: {{ $invoice->jumlah_formatted }}</p>
            </div>
            <a href="{{ route('penghuni.tagihan.show', $invoice) }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                &larr; Batal
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-100 shadow-sm">
            <div class="mb-6 p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                <span class="text-xs uppercase font-bold text-indigo-700">Rincian Yang Harus Dibayar</span>
                <div class="flex items-baseline justify-between mt-1">
                    <span class="text-2xl font-black text-indigo-900">{{ $invoice->jumlah_formatted }}</span>
                    <span class="text-xs text-indigo-700">Kamar {{ $invoice->rental->room->kode_kamar }}</span>
                </div>
            </div>

            <form action="{{ route('penghuni.pembayaran.store', $invoice) }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ metode: 'transfer' }">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Metode Pembayaran <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-4 mt-2">
                        <label class="flex items-center p-3.5 border rounded-xl cursor-pointer hover:bg-gray-50" :class="metode === 'transfer' ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-200'">
                            <input type="radio" name="metode" value="transfer" x-model="metode" class="text-indigo-600 focus:ring-indigo-500">
                            <div class="ms-3">
                                <span class="block text-sm font-bold text-gray-900">Transfer Bank</span>
                                <span class="block text-xs text-gray-500">Upload bukti struk/screenshot</span>
                            </div>
                        </label>
                        <label class="flex items-center p-3.5 border rounded-xl cursor-pointer hover:bg-gray-50" :class="metode === 'tunai' ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-200'">
                            <input type="radio" name="metode" value="tunai" x-model="metode" class="text-indigo-600 focus:ring-indigo-500">
                            <div class="ms-3">
                                <span class="block text-sm font-bold text-gray-900">Tunai / Cash</span>
                                <span class="block text-xs text-gray-500">Bayar langsung ke pengelola</span>
                            </div>
                        </label>
                    </div>
                    @error('metode')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Tanggal Transaksi Pembayaran <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="mt-1 w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @error('tanggal_bayar') border-rose-500 @enderror" required>
                    @error('tanggal_bayar')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Bukti Transfer (hanya wajib jika metode transfer) -->
                <div x-show="metode === 'transfer'">
                    <label class="block text-sm font-semibold text-gray-700">Foto Bukti Transfer <span class="text-rose-500">*</span></label>
                    <input type="file" name="bukti_transfer" accept="image/*" class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP (Maksimal 2MB).</p>
                    @error('bukti_transfer')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('penghuni.tagihan.show', $invoice) }}" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-sm">
                        Kirim Konfirmasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

