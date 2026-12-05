<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomRequest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Daftar kamar dengan pencarian dan filter status.
     */
    public function index(Request $request)
    {
        $query = Room::query();

        // Filter berdasarkan status kamar
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan kode atau tipe kamar
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_kamar', 'like', "%{$search}%")
                  ->orWhere('tipe', 'like', "%{$search}%")
                  ->orWhere('fasilitas', 'like', "%{$search}%");
            });
        }

        $rooms = $query->orderBy('kode_kamar')->paginate(10)->withQueryString();

        return view('admin.kamar.index', compact('rooms'));
    }

    /**
     * Form tambah kamar baru.
     */
    public function create()
    {
        return view('admin.kamar.create');
    }

    /**
     * Simpan kamar baru ke database.
     */
    public function store(RoomRequest $request)
    {
        $data = $request->validated();

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        Room::create($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    /**
     * Detail kamar (termasuk riwayat sewa).
     */
    public function show(Room $kamar)
    {
        $kamar->load(['rentals.tenant.user', 'rentals' => function ($q) {
            $q->latest();
        }]);

        return view('admin.kamar.show', compact('kamar'));
    }

    /**
     * Form edit kamar.
     */
    public function edit(Room $kamar)
    {
        return view('admin.kamar.edit', compact('kamar'));
    }

    /**
     * Update data kamar.
     */
    public function update(RoomRequest $request, Room $kamar)
    {
        $data = $request->validated();

        // Ganti foto jika ada upload baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($kamar->foto) {
                Storage::disk('public')->delete($kamar->foto);
            }
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        } else {
            // Pertahankan foto lama
            unset($data['foto']);
        }

        $kamar->update($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    /**
     * Hapus kamar (hanya jika tidak ada rental aktif).
     */
    public function destroy(Room $kamar)
    {
        // Cegah hapus kamar yang sedang terisi
        if ($kamar->status === 'terisi') {
            return back()->with('error', 'Kamar yang sedang terisi tidak dapat dihapus.');
        }

        // Hapus foto dari storage
        if ($kamar->foto) {
            Storage::disk('public')->delete($kamar->foto);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
