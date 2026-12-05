<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Buat 1 akun admin dan 5 akun penghuni dengan password 'password'.
     */
    public function run(): void
    {
        // Akun admin (pemilik kos)
        User::create([
            'name'              => 'Admin Kos',
            'email'             => 'admin@kos.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        // Akun penghuni 1 - 5 (sudah punya kamar di RentalSeeder)
        $penghuni = [
            ['name' => 'Budi Santoso',   'email' => 'budi@example.com'],
            ['name' => 'Siti Rahayu',    'email' => 'siti@example.com'],
            ['name' => 'Ahmad Fauzi',    'email' => 'ahmad@example.com'],
            ['name' => 'Dewi Kartika',   'email' => 'dewi@example.com'],
            ['name' => 'Rizky Pratama',  'email' => 'rizky@example.com'],
        ];

        foreach ($penghuni as $data) {
            User::create([
                'name'              => $data['name'],
                'email'             => $data['email'],
                'password'          => Hash::make('password'),
                'role'              => 'penghuni',
                'email_verified_at' => now(),
            ]);
        }
    }
}

