<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Tenant;
use App\Models\Rental;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RentalSeeder extends Seeder
{
    /**
     * Buat data sewa untuk 5 penghuni.
     * 4 penghuni aktif, 1 penghuni sudah selesai (riwayat).
     * Update status kamar yang terisi menjadi 'terisi'.
     */
    public function run(): void
    {
        $tenants = Tenant::with('user')->get();
        $rooms   = Room::orderBy('id')->get();

        $rentalData = [
            // tenant 1 - aktif di kamar A-01 (mulai 5 bulan lalu)
            [
                'tenant_index' => 0,
                'room_index'   => 0, // A-01
                'tanggal_masuk' => Carbon::now()->subMonths(5)->startOfMonth(),
                'tanggal_keluar' => null,
                'status'        => 'aktif',
            ],
            // tenant 2 - aktif di kamar B-01 (mulai 4 bulan lalu)
            [
                'tenant_index' => 1,
                'room_index'   => 4, // B-01
                'tanggal_masuk' => Carbon::now()->subMonths(4)->startOfMonth(),
                'tanggal_keluar' => null,
                'status'        => 'aktif',
            ],
            // tenant 3 - aktif di kamar B-02 (mulai 3 bulan lalu)
            [
                'tenant_index' => 2,
                'room_index'   => 5, // B-02
                'tanggal_masuk' => Carbon::now()->subMonths(3)->startOfMonth(),
                'tanggal_keluar' => null,
                'status'        => 'aktif',
            ],
            // tenant 4 - aktif di kamar C-01 (mulai 2 bulan lalu)
            [
                'tenant_index' => 3,
                'room_index'   => 7, // C-01
                'tanggal_masuk' => Carbon::now()->subMonths(2)->startOfMonth(),
                'tanggal_keluar' => null,
                'status'        => 'aktif',
            ],
            // tenant 5 - sudah selesai (riwayat), kamar A-02
            [
                'tenant_index' => 4,
                'room_index'   => 1, // A-02 - tetap kosong karena sudah selesai
                'tanggal_masuk'  => Carbon::now()->subMonths(8)->startOfMonth(),
                'tanggal_keluar' => Carbon::now()->subMonths(2)->endOfMonth(),
                'status'         => 'selesai',
            ],
        ];

        foreach ($rentalData as $data) {
            $tenant = $tenants[$data['tenant_index']];
            $room   = $rooms[$data['room_index']];

            Rental::create([
                'tenant_id'      => $tenant->id,
                'room_id'        => $room->id,
                'tanggal_masuk'  => $data['tanggal_masuk'],
                'tanggal_keluar' => $data['tanggal_keluar'],
                'status'         => $data['status'],
            ]);

            // Update status kamar jika rental aktif
            if ($data['status'] === 'aktif') {
                $room->update(['status' => 'terisi']);
            }
        }

        // Tandai 1 kamar sebagai sedang perbaikan (demo)
        Room::where('kode_kamar', 'A-03')->update(['status' => 'perbaikan']);
    }
}

