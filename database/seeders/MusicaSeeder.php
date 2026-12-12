<?php

namespace Database\Seeders;

use App\Models\Musica;
use Illuminate\Database\Seeder;

class MusicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $musicas = [
            ['Bad Romance', 'Lady Gaga', 'Pop', 'Inglês', '04:54'],
            ['Poker Face', 'Lady Gaga', 'Pop', 'Inglês', '03:57'],

            ['Bohemian Rhapsody', 'Queen', 'Rock', 'Inglês', '05:55'],
            ['Another One Bites the Dust', 'Queen', 'Rock', 'Inglês', '03:35'],

            ['Sweet Child O Mine', 'Guns N Roses', 'Rock', 'Inglês', '05:56'],
            ['November Rain', 'Guns N Roses', 'Rock', 'Inglês', '08:57'],

            ['Chop Suey!', 'System of a Down', 'Metal', 'Inglês', '03:30'],
            ['Toxicity', 'System of a Down', 'Metal', 'Inglês', '03:38'],

            ['vampire', 'Olivia Rodrigo', 'Pop', 'Inglês', '03:39'],
            ['good 4 u', 'Olivia Rodrigo', 'Pop', 'Inglês', '02:58'],

            ['Infiel', 'Marília Mendonça', 'Sertanejo', 'Português', '03:05'],
            ['De Quem É a Culpa?', 'Marília Mendonça', 'Sertanejo', 'Português', '03:20'],

            ['Caneta Azul', 'Manoel Gomes', 'Brega', 'Português', '02:20'],
            ['Lá Ele', 'Manoel Gomes', 'Brega', 'Português', '02:40'],

            ['Envolver', 'Anitta', 'Pop', 'Espanhol', '03:13'],
            ['Show das Poderosas', 'Anitta', 'Funk', 'Português', '02:58'],

            ['Deixa Acontecer', 'Thiaguinho', 'Pagode', 'Português', '03:30'],
            ['Ainda Bem', 'Thiaguinho', 'Pagode', 'Português', '03:30'],

            ['Pony', 'D$ Luqi', 'Rap', 'Português', '03:00'],
            ['lado a lado b', 'D$ Luqi', 'Rap', 'Português', '03:00'],

            ['World is Mine', 'Hatsune Miku', 'Vocaloid', 'Japonês', '04:15'],
            ['Melt', 'Hatsune Miku', 'Vocaloid', 'Japonês', '04:16'],

            ['Tití Me Preguntó', 'Bad Bunny', 'Reggaeton', 'Espanhol', '04:03'],
            ['Me Porto Bonito', 'Bad Bunny', 'Reggaeton', 'Espanhol', '02:58'],

            ['Dynamite', 'BTS', 'K-pop', 'Inglês', '03:19'],
            ['Butter', 'BTS', 'K-pop', 'Inglês', '02:44'],

            ['In the End', 'Linkin Park', 'Rock', 'Inglês', '03:36'],
            ['Numb', 'Linkin Park', 'Rock', 'Inglês', '03:07'],

            ['All I Want for Christmas Is You', 'Mariah Carey', 'Natal', 'Inglês', '04:01'],

            ['Fico Assim Sem Você (Paródia Minecraft)', 'AuthenticGames', 'Paródia de Minecraft', 'Português', '03:30'],
            ['Minecraft - Música', 'AuthenticGames', 'Paródia de Minecraft', 'Português', '03:30'],
        ];

        foreach ($musicas as $musica) {
            Musica::create([
                'titulo' => $musica[0],
                'artista' => $musica[1],
                'genero' => $musica[2],
                'idioma' => $musica[3],
                'duracao' => $musica[4],
                'link' => 'https://www.youtube.com/results?search_query=' . urlencode($musica[1] . ' ' . $musica[0]),
            ]);
        }
    }
}
