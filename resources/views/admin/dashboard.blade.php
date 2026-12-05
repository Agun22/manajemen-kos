<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Dashboard Admin
                </h2>
                <p class="text-sm text-gray-500 mt-1">Ringkasan kondisi hunian kos, status tagihan, dan pendapatan.</p>
            </div>
            <div class="flex items-center gap-2">
                <form action="{{ route('admin.tagihan.generate') }}" method="POST" onsubmit="return confirm('Generate tagihan bulan ini untuk semua rental aktif?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Generate Tagihan Bulan Ini
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Notifikasi jika ada pembayaran menunggu verifikasi -->
        @if($menungguVerifikasi > 0)
            <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-amber-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-bold text-amber-800">Verifikasi Pembayaran Diperlukan</h4>
                        <p class="text-xs text-amber-700">Terdapat {{ $menungguVerifikasi }} bukti transfer baru dari penghuni yang menunggu persetujuan Anda.</p>
                    </div>
                </div>
                <a href="{{ route('admin.pembayaran.index') }}" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-md shadow-sm">
                    Lihat Pembayaran &rarr;
                </a>
            </div>
        @endif

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Pendapatan Bulan Ini -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pendapatan Bulan Ini</span>
                    <span class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4">
                    <h3 class="text-2xl font-bold text-gray-900">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Pembayaran lunas bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
                </div>
            </div>

            <!-- Kamar Terisi & Kosong -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Okupansi Kamar</span>
                    <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $kamarTerisi }} <span class="text-sm font-normal text-gray-500">/ {{ $totalKamar }} Terisi</span></h3>
                </div>
                <div class="mt-2 flex items-center gap-3 text-xs">
                    <span class="text-emerald-600 font-semibold">● {{ $kamarKosong }} Kosong</span>
                    <span class="text-amber-600 font-semibold">● {{ $kamarPerbaikan }} Perbaikan</span>
                </div>
            </div>

            <!-- Tagihan Belum Lunas -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Tagihan Tertunda</span>
                    <span class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $tagihanBelumBayar }} <span class="text-sm font-normal text-gray-500">Tagihan</span></h3>
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $tagihanTerlambat }} tagihan telah lewat jatuh tempo</p>
                </div>
            </div>

            <!-- Aksi Cepat -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Navigasi Cepat</span>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.kamar.create') }}" class="text-center py-2 px-2 bg-gray-50 hover:bg-gray-100 text-xs font-medium text-gray-700 rounded-md border border-gray-200">
                        + Tambah Kamar
                    </a>
                    <a href="{{ route('admin.sewa.create') }}" class="text-center py-2 px-2 bg-indigo-50 hover:bg-indigo-100 text-xs font-medium text-indigo-700 rounded-md border border-indigo-200">
                        + Catat Sewa
                    </a>
                    <a href="{{ route('admin.penghuni.create') }}" class="text-center py-2 px-2 bg-gray-50 hover:bg-gray-100 text-xs font-medium text-gray-700 rounded-md border border-gray-200">
                        + Penghuni Baru
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="text-center py-2 px-2 bg-gray-50 hover:bg-gray-100 text-xs font-medium text-gray-700 rounded-md border border-gray-200">
                        Rekap Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Grafik Pendapatan 6 Bulan Terakhir -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-lg text-gray-900">Tren Pendapatan Kos</h3>
                    <p class="text-xs text-gray-500">Rekap pemasukan sewa kos selama 6 bulan terakhir</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartData = @json($grafikData);
            const labels = chartData.map(item => item.label);
            const totals = chartData.map(item => item.total);

            const ctx = document.getElementById('incomeChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: totals,
                        backgroundColor: 'rgba(79, 70, 229, 0.85)',
                        borderColor: 'rgb(79, 70, 229)',
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000000) + ' Jt';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>

