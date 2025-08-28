<?php

namespace Database\Factories;
use App\Models\Tamu;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tamu>
 */
class TamuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Tamu::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'telp' => '08' . $this->faker->numerify('#-###-###'),
            'email' => $this->faker->safeEmail(),
            'alamat' => $this->faker->address(),
            'asal_instansi' => $this->faker->company(),
            'karyawan_id' => 4,
            'keperluan' => $this->faker->sentence(),
            'created_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
        ];
    }
}
