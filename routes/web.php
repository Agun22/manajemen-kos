<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController as AdminPayment;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Penghuni\DashboardController as PenghuniDashboard;
use App\Http\Controllers\Penghuni\InvoiceController as PenghuniInvoice;
use App\Http\Controllers\Penghuni\PaymentController as PenghuniPayment;
use Illuminate\Support\Facades\Route;

// Halaman utama redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard redirector sesuai role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('penghuni.dashboard');
})->middleware(['auth'])->name('dashboard');

// ============================================================
// ROUTE ADMIN - hanya dapat diakses oleh role admin
// ============================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // CRUD Kamar
    Route::resource('kamar', RoomController::class);

    // CRUD Penghuni
    Route::resource('penghuni', TenantController::class);

    // Manajemen Sewa
    Route::resource('sewa', RentalController::class);
    Route::patch('/sewa/{rental}/selesai', [RentalController::class, 'selesai'])->name('sewa.selesai');

    // Tagihan
    Route::get('/tagihan', [InvoiceController::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/{invoice}', [InvoiceController::class, 'show'])->name('tagihan.show');
    Route::post('/tagihan/generate', [InvoiceController::class, 'generate'])->name('tagihan.generate');

    // Pembayaran - verifikasi
    Route::get('/pembayaran', [AdminPayment::class, 'index'])->name('pembayaran.index');
    Route::patch('/pembayaran/{payment}/terima', [AdminPayment::class, 'terima'])->name('pembayaran.terima');
    Route::patch('/pembayaran/{payment}/tolak', [AdminPayment::class, 'tolak'])->name('pembayaran.tolak');

    // Laporan & PDF
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/kwitansi/{payment}/pdf', [ReportController::class, 'kwitansiPdf'])->name('kwitansi.pdf');
});

// ============================================================
// ROUTE PENGHUNI - hanya dapat diakses oleh role penghuni
// ============================================================
Route::middleware(['auth', 'penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    // Dashboard penghuni
    Route::get('/dashboard', [PenghuniDashboard::class, 'index'])->name('dashboard');

    // Daftar tagihan penghuni
    Route::get('/tagihan', [PenghuniInvoice::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/{invoice}', [PenghuniInvoice::class, 'show'])->name('tagihan.show');

    // Upload bukti pembayaran
    Route::get('/tagihan/{invoice}/bayar', [PenghuniPayment::class, 'create'])->name('pembayaran.create');
    Route::post('/tagihan/{invoice}/bayar', [PenghuniPayment::class, 'store'])->name('pembayaran.store');

    // Riwayat pembayaran
    Route::get('/riwayat', [PenghuniPayment::class, 'index'])->name('riwayat');

    // Kwitansi PDF (penghuni)
    Route::get('/kwitansi/{payment}/pdf', [PenghuniPayment::class, 'kwitansiPdf'])->name('kwitansi.pdf');
});

// Profile (admin & penghuni)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
