<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TenantRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    /**
     * Daftar penghuni dengan pencarian.
     */
    public function index(Request $request)
    {
        $query = Tenant::with(['user', 'activeRental.room']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('no_hp', 'like', "%{$search}%")
              ->orWhere('no_ktp', 'like', "%{$search}%");
        }

        $tenants = $query->latest()->paginate(10)->withQueryString();

        return view('admin.penghuni.index', compact('tenants'));
    }

    /**
     * Form tambah penghuni baru.
     */
    public function create()
    {
        return view('admin.penghuni.create');
    }

    /**
     * Simpan data penghuni baru (user + tenant dalam satu transaksi).
     */
    public function store(TenantRequest $request)
    {
        DB::transaction(function () use ($request) {
            // Buat akun user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'penghuni',
            ]);

            // Buat data detail penghuni
            Tenant::create([
                'user_id'        => $user->id,
                'no_hp'          => $request->no_hp,
                'no_ktp'         => $request->no_ktp,
                'alamat_asal'    => $request->alamat_asal,
                'kontak_darurat' => $request->kontak_darurat,
            ]);
        });

        return redirect()->route('admin.penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    /**
     * Detail penghuni.
     */
    public function show(Tenant $penghuni)
    {
        $penghuni->load([
            'user',
            'rentals.room',
            'rentals.invoices',
        ]);

        return view('admin.penghuni.show', compact('penghuni'));
    }

    /**
     * Form edit penghuni.
     */
    public function edit(Tenant $penghuni)
    {
        $penghuni->load('user');
        return view('admin.penghuni.edit', compact('penghuni'));
    }

    /**
     * Update data penghuni.
     */
    public function update(TenantRequest $request, Tenant $penghuni)
    {
        DB::transaction(function () use ($request, $penghuni) {
            // Update data user
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $penghuni->user->update($userData);

            // Update data detail penghuni
            $penghuni->update([
                'no_hp'          => $request->no_hp,
                'no_ktp'         => $request->no_ktp,
                'alamat_asal'    => $request->alamat_asal,
                'kontak_darurat' => $request->kontak_darurat,
            ]);
        });

        return redirect()->route('admin.penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    /**
     * Hapus penghuni (hanya jika tidak ada rental aktif).
     */
    public function destroy(Tenant $penghuni)
    {
        // Cegah hapus penghuni yang masih aktif sewa
        if ($penghuni->activeRental()->exists()) {
            return back()->with('error', 'Penghuni yang masih aktif menyewa tidak dapat dihapus.');
        }

        DB::transaction(function () use ($penghuni) {
            $penghuni->user->delete(); // cascade ke tenant
        });

        return redirect()->route('admin.penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }
}
