<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    /** @use HasFactory<\Database\Factories\EquipamentoFactory> */
    use HasFactory;

    protected $fillable = [
        'nome',
        'tipo',
        'marca',
        'sala_id',
        'status',
        'foto',
    ];

    public function sala()
    {
        return $this->belongsTo(Sala::class, 'sala_id');
    }
}
