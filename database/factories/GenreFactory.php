<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Genre>
 */
class GenreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_genre' => fake()->randomElement([
            ]),
            'deskripsi' => '',
            'asal_genre' => fake()->randomElement([
            ]),
            'status' => fake()->randomElement([
                'Aktif',
                'Nonaktif',
                'On going',
            ]),
        ];
    }
}
