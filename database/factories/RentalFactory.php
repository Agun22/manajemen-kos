<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class RentalFactory extends Factory
{
    public function definition(): array
    {
        $tanggalMasuk = $this->faker->dateTimeBetween('-6 months', '-1 month');

        return [
            'tenant_id'      => Tenant::factory(),
            'room_id'        => Room::factory(),
            'tanggal_masuk'  => $tanggalMasuk,
            'tanggal_keluar' => null,
            'status'         => 'aktif',
        ];
    }
}
