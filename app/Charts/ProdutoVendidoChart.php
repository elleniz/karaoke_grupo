<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class ProdutoVendidoChart
{
    public function build(): \ArielMejiaDev\LarapexCharts\BarChart
    {
        $produtosVendidos = DB::table('item_compras')
            ->join('produtos', 'produtos.id', '=', 'item_compras.produto_id')
            ->select('produtos.nome', DB::raw('sum(item_compras.quantidade) as qtd_vendida'))
            ->groupBy('produtos.nome')
            ->orderBy('qtd_vendida', 'desc')
            ->get();

        $nomeProdutos = [];
        $qtdVendida = [];

        foreach ($produtosVendidos as $item) {
            $nomeProdutos[] = $item->nome;
            $qtdVendida[] = (int) $item->qtd_vendida;
        }

        return (new LarapexChart)->barChart()
            ->setTitle('Produtos mais vendidos')
            ->setSubtitle('Quantidade vendida nas compras')
            ->addData($qtdVendida, 'Quantidade vendida')
            ->setXAxis($nomeProdutos)
            ->setColors(['#8b5cf6'])
            ->setHeight(330);
    }
}
