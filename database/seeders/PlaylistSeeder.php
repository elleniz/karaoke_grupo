<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Musica;
use App\Models\Playlist;

class PlaylistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $playlists = Playlist::factory()->count(6)->create();

        foreach ($playlists as $playlist) {
            $musicas = Musica::where('genero', $playlist->genero)->pluck('id');
            $playlist->musicas()->attach($musicas);
        }
    }
}
