<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'invoice_id'        => Invoice::factory(),
            'tanggal_bayar'     => $this->faker->dateTimeBetween('-1 month', 'now'),
            'metode'            => $this->faker->randomElement(['transfer', 'tunai']),
            'bukti_transfer'    => null,
            'status_verifikasi' => 'diterima',
            'catatan'           => null,
        ];
    }
}
