<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Musica extends Model
{
    /** @use HasFactory<\Database\Factories\MusicaFactory> */
    use HasFactory;

    protected $fillable = [
        'titulo',
        'artista',
        'genero',
        'idioma',
        'duracao',
        'link',
    ];

    //N:N - uma música pode estar em várias playlists 
    public function playlists()
    {
        return $this->belongsToMany(Playlist::class, 'musica_playlist')->withTimestamps();
    }
}
