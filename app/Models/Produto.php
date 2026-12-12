<?php

namespace App\Models;
//verificado
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    /** @use HasFactory<\Database\Factories\ProdutoFactory> */
    use HasFactory;

    protected $fillable = [
        'nome',
        'preco',
        'categoria',
        'alcoolico',
        'estoque',
        'imagem',
    ];

    protected $casts = [
        'preco' => 'float',
        'alcoolico' => 'boolean',
        'estoque' => 'integer',
    ];


    //1 produto tem n itensreserva
    public function itemReservas()
    {
        return $this->hasMany(ItemReserva::class);
    }

    //1 produto tem n itenscompra
    public function itemCompras()
    {
        return $this->hasMany(ItemCompra::class);
    }
}
