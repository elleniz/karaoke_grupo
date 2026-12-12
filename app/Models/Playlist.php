<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//verificado
class Playlist extends Model
{
    /** @use HasFactory<\Database\Factories\PlaylistFactory> */
    use HasFactory;

    protected $fillable = [
        'nome',
        'genero',
        'link',
        'capa',
    ];

    //1 playlist tem 1 reserva (?)
    public function reserva()
    {
        return $this->hasOne(Reserva::class);
    }

    //N:N - uma playlist tem várias músicas
    public function musicas()
    {
        return $this->belongsToMany(Musica::class, 'musica_playlist')->withTimestamps();
    }
}
