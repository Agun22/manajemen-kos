<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    /**
     * Buat data detail untuk 5 penghuni yang sudah ada di tabel users.
     */
    public function run(): void
    {
        // Ambil semua user penghuni yang sudah dibuat di UserSeeder
        $penghuniUsers = User::where('role', 'penghuni')->get();

        $detailPenghuni = [
            [
                'no_hp'          => '081234567890',
                'no_ktp'         => '3201010101900001',
                'alamat_asal'    => 'Jl. Mawar No. 10, Bandung, Jawa Barat',
                'kontak_darurat' => 'Hartono (Ayah) / 081234567800',
            ],
            [
                'no_hp'          => '082345678901',
                'no_ktp'         => '3201010101900002',
                'alamat_asal'    => 'Jl. Melati No. 5, Surabaya, Jawa Timur',
                'kontak_darurat' => 'Wati (Ibu) / 082345678900',
            ],
            [
                'no_hp'          => '083456789012',
                'no_ktp'         => '3201010101900003',
                'alamat_asal'    => 'Jl. Anggrek No. 20, Yogyakarta, DIY',
                'kontak_darurat' => 'Fauzan (Kakak) / 083456789000',
            ],
            [
                'no_hp'          => '084567890123',
                'no_ktp'         => '3201010101900004',
                'alamat_asal'    => 'Jl. Kenanga No. 8, Semarang, Jawa Tengah',
                'kontak_darurat' => 'Kartono (Ayah) / 084567890000',
            ],
            [
                'no_hp'          => '085678901234',
                'no_ktp'         => '3201010101900005',
                'alamat_asal'    => 'Jl. Dahlia No. 3, Bekasi, Jawa Barat',
                'kontak_darurat' => 'Sari (Ibu) / 085678901200',
            ],
        ];

        foreach ($penghuniUsers as $index => $user) {
            Tenant::create(array_merge(
                ['user_id' => $user->id],
                $detailPenghuni[$index]
            ));
        }
    }
}

