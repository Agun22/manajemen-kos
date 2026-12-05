<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Buat 10 kamar dengan tipe dan harga bervariasi.
     * Status awal semua 'kosong' — akan diupdate oleh RentalSeeder.
     */
    public function run(): void
    {
        $kamar = [
            // Kamar Standar (A)
            ['kode_kamar' => 'A-01', 'tipe' => 'Standar', 'harga_per_bulan' => 600000,  'fasilitas' => 'Kasur, Lemari Pakaian, Kipas Angin, WiFi'],
            ['kode_kamar' => 'A-02', 'tipe' => 'Standar', 'harga_per_bulan' => 600000,  'fasilitas' => 'Kasur, Lemari Pakaian, Kipas Angin, WiFi'],
            ['kode_kamar' => 'A-03', 'tipe' => 'Standar', 'harga_per_bulan' => 650000,  'fasilitas' => 'Kasur, Lemari Pakaian, Meja Belajar, Kipas Angin, WiFi'],
            ['kode_kamar' => 'A-04', 'tipe' => 'Standar', 'harga_per_bulan' => 650000,  'fasilitas' => 'Kasur, Lemari Pakaian, Meja Belajar, Kipas Angin, WiFi'],
            // Kamar Deluxe (B)
            ['kode_kamar' => 'B-01', 'tipe' => 'Deluxe',  'harga_per_bulan' => 1000000, 'fasilitas' => 'Kasur, Lemari Pakaian, AC, Kamar Mandi Dalam, WiFi, Meja Belajar'],
            ['kode_kamar' => 'B-02', 'tipe' => 'Deluxe',  'harga_per_bulan' => 1000000, 'fasilitas' => 'Kasur, Lemari Pakaian, AC, Kamar Mandi Dalam, WiFi, Meja Belajar'],
            ['kode_kamar' => 'B-03', 'tipe' => 'Deluxe',  'harga_per_bulan' => 1100000, 'fasilitas' => 'Kasur, Lemari Pakaian, AC, Kamar Mandi Dalam, WiFi, TV, Meja Belajar'],
            // Kamar VIP (C)
            ['kode_kamar' => 'C-01', 'tipe' => 'VIP',     'harga_per_bulan' => 1500000, 'fasilitas' => 'Kasur Spring Bed, Lemari Pakaian, AC, Kamar Mandi Dalam, WiFi, TV, Kulkas, Meja Kerja'],
            ['kode_kamar' => 'C-02', 'tipe' => 'VIP',     'harga_per_bulan' => 1500000, 'fasilitas' => 'Kasur Spring Bed, Lemari Pakaian, AC, Kamar Mandi Dalam, WiFi, TV, Kulkas, Meja Kerja'],
            ['kode_kamar' => 'C-03', 'tipe' => 'VIP',     'harga_per_bulan' => 1800000, 'fasilitas' => 'Kasur Spring Bed, Lemari Pakaian, AC, Kamar Mandi Dalam, WiFi, TV, Kulkas, Meja Kerja, Sofa'],
        ];

        foreach ($kamar as $data) {
            Room::create(array_merge($data, ['status' => 'kosong', 'foto' => null]));
        }
    }
}

