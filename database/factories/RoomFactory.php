<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        $tipe = $this->faker->randomElement(['Standar', 'Deluxe', 'VIP']);
        $harga = match ($tipe) {
            'Standar' => $this->faker->numberBetween(500000, 800000),
            'Deluxe'  => $this->faker->numberBetween(900000, 1200000),
            'VIP'     => $this->faker->numberBetween(1300000, 2000000),
        };

        $fasilitas = [
            'AC', 'Kamar Mandi Dalam', 'WiFi', 'Lemari Pakaian',
            'Meja Belajar', 'Kasur', 'Kipas Angin', 'TV', 'Kulkas',
        ];

        return [
            'tipe'           => $tipe,
            'harga_per_bulan' => $harga,
            'fasilitas'      => implode(', ', $this->faker->randomElements($fasilitas, $this->faker->numberBetween(3, 6))),
            'status'         => 'kosong',
            'foto'           => null,
        ];
    }
}
