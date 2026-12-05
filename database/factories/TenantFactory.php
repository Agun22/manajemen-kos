<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'        => User::factory()->state(['role' => 'penghuni']),
            'no_hp'          => '08' . $this->faker->numerify('#########'),
            'no_ktp'         => $this->faker->unique()->numerify('################'),
            'alamat_asal'    => $this->faker->address(),
            'kontak_darurat' => $this->faker->name() . ' / 08' . $this->faker->numerify('#########'),
        ];
    }
}
