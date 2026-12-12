<?php

namespace Database\Factories;

use App\Models\Musica;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Musica>
 */
class MusicaFactory extends Factory
{

    public function definition(): array
    {
        return [
            'titulo' => fake()->words(3, true),
            'artista' => fake()->name(),
            'genero' => fake()->randomElement(['Sertanejo', 'Rock', 'Pop', 'MPB', 'Pagode', 'Metal', 'Funk', 'Internacional']),
            'idioma' => fake()->randomElement(['Português', 'Inglês', 'Espanhol']),
            'duracao' => sprintf('%02d:%02d', fake()->numberBetween(2, 6), fake()->numberBetween(0, 59)),
            'link' => fake()->url(),
        ];
    }
}
