<?php

namespace App\Models;
//verificado
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCompra extends Model
{
    /** @use HasFactory<\Database\Factories\ItemCompraFactory> */
    use HasFactory;

    protected $fillable = [
        'compra_id',
        'produto_id',
        'quantidade',
    ];

    protected $casts = [
        'compra_id' => 'integer',
        'produto_id' => 'integer',
        'quantidade' => 'integer',
    ];

    //1 compra tem n itenscompra
    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    //1 itemcompra tem 1 produto
    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}
