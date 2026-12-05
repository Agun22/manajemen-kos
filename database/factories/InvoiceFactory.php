<?php

namespace Database\Factories;

use App\Models\Rental;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        $periode = Carbon::now()->subMonth()->format('Y-m');
        $jatuhTempo = Carbon::parse($periode . '-01')->addMonth()->setDay(10);

        return [
            'rental_id'  => Rental::factory(),
            'periode'    => $periode,
            'jatuh_tempo' => $jatuhTempo,
            'jumlah'     => $this->faker->numberBetween(500000, 2000000),
            'status'     => 'belum_bayar',
        ];
    }
}
