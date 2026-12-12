<?php

namespace App\Http\Controllers;

use App\Charts\MusicaGeneroChart;
use App\Charts\ProdutoVendidoChart;
use App\Charts\ReservaSalaChart;

class GraficoController extends Controller
{
    public function index(
        ReservaSalaChart $reservaSalaChart,
        ProdutoVendidoChart $produtoVendidoChart,
        MusicaGeneroChart $musicaGeneroChart
    ) {
        return view('grafico.index', [
            'reservaSalaChart' => $reservaSalaChart->build(),
            'produtoVendidoChart' => $produtoVendidoChart->build(),
            'musicaGeneroChart' => $musicaGeneroChart->build(),
        ]);
    }
}
