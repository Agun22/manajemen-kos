<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RentalRequest;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    /**
     * Daftar semua rental/sewa dengan filter status.
     */
    public function index(Request $request)
    {
        $query = Rental::with(['tenant.user', 'room']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('tenant.user', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('room', fn ($q) => $q->where('kode_kamar', 'like', "%{$search}%"));
        }

        $rentals = $query->latest()->paginate(10)->withQueryString();

        return view('admin.sewa.index', compact('rentals'));
    }

    /**
     * Form catat sewa baru.
     */
    public function create()
    {
        // Hanya tampilkan penghuni yang tidak sedang aktif sewa
        $tenants = Tenant::with('user')
            ->whereDoesntHave('rentals', fn ($q) => $q->where('status', 'aktif'))
            ->get();

        // Hanya kamar yang kosong
        $rooms = Room::where('status', 'kosong')->orderBy('kode_kamar')->get();

        return view('admin.sewa.create', compact('tenants', 'rooms'));
    }

    /**
     * Simpan data sewa baru.
     * Aturan: kamar terisi tidak bisa disewa, otomatis ubah status kamar jadi terisi.
     */
    public function store(RentalRequest $request)
    {
        $room = Room::findOrFail($request->room_id);

        // Validasi tambahan: kamar harus kosong
        if (!$room->isAvailable()) {
            return back()->with('error', 'Kamar yang dipilih tidak tersedia (status: ' . $room->status . ').')
                         ->withInput();
        }

        // Validasi: penghuni tidak boleh aktif sewa di tempat lain
        $tenant = Tenant::findOrFail($request->tenant_id);
        if ($tenant->activeRental()->exists()) {
            return back()->with('error', 'Penghuni ini sudah memiliki sewa aktif.')
                         ->withInput();
        }

        // Buat rental baru
        Rental::create([
            'tenant_id'     => $request->tenant_id,
            'room_id'       => $request->room_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status'        => 'aktif',
        ]);

        // Ubah status kamar menjadi terisi
        $room->update(['status' => 'terisi']);

        return redirect()->route('admin.sewa.index')
            ->with('success', 'Data sewa berhasil dicatat. Kamar telah berubah status menjadi terisi.');
    }

    /**
     * Detail sewa.
     */
    public function show(Rental $sewa)
    {
        $sewa->load(['tenant.user', 'room', 'invoices.payments']);
        return view('admin.sewa.show', compact('sewa'));
    }

    /**
     * Form edit sewa (hanya untuk admin).
     */
    public function edit(Rental $sewa)
    {
        return view('admin.sewa.edit', compact('sewa'));
    }

    public function update(Request $request, Rental $sewa)
    {
        // Tidak diperlukan untuk alur utama, gunakan endpoint selesai
        return redirect()->route('admin.sewa.index');
    }

    public function destroy(Rental $sewa)
    {
        return back()->with('error', 'Hapus sewa tidak diperbolehkan. Gunakan fitur Selesai Sewa.');
    }

    /**
     * Tandai sewa sebagai selesai (penghuni keluar).
     * Otomatis ubah status kamar kembali ke kosong.
     */
    public function selesai(Rental $rental)
    {
        if ($rental->status !== 'aktif') {
            return back()->with('error', 'Sewa ini sudah tidak aktif.');
        }

        // Perbarui data rental
        $rental->update([
            'status'         => 'selesai',
            'tanggal_keluar' => Carbon::today(),
        ]);

        // Ubah status kamar kembali ke kosong
        $rental->room->update(['status' => 'kosong']);

        return redirect()->route('admin.sewa.index')
            ->with('success', 'Sewa selesai. Status kamar ' . $rental->room->kode_kamar . ' kembali kosong.');
    }
}
