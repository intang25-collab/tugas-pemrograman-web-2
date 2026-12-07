<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\Novel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Novel>
 */
class NovelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'genre_id' => Genre::factory(),
            'judul_novel' => fake()->sentence(3),
            'nama_penulis' => fake()->name(),
            'tahun_terbit' => fake()->numberBetween(2000, 2026),
            'penerbit' => fake()->company(),
            'jumlah_halaman' => fake()->numberBetween(100, 500),
            'sinopsis' => fake()->paragraph(),
            'status' => fake()->randomElement([
                'Tersedia',
                'Tidak Tersedia',
            ]),
        ];
    }
}
