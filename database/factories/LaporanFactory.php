<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaporanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::where('role', 'warga')->inRandomOrder()->value('id'),
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'rt_id' => Rt::inRandomOrder()->value('id'),
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->paragraph(),
            'foto' => null,
            'status' => fake()->randomElement(['dilaporkan', 'diproses', 'selesai']),
            'tanggal_lapor' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
        ];
    }
}
