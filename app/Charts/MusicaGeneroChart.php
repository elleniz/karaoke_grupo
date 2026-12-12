<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class MusicaGeneroChart
{
    public function build(): \ArielMejiaDev\LarapexCharts\PolarAreaChart
    {
        $musicasPorGenero = DB::table('musicas')
            ->select('genero', DB::raw('count(1) as qtd_musicas'))
            ->groupBy('genero')
            ->orderBy('qtd_musicas', 'desc')
            ->get();

        $generos = [];
        $qtdMusicas = [];

        foreach ($musicasPorGenero as $item) {
            $generos[] = $item->genero;
            $qtdMusicas[] = $item->qtd_musicas;
        }

        return (new LarapexChart)->polarAreaChart()
            ->setTitle('Músicas por gênero')
            ->setSubtitle('Catálogo de músicas do karaokê')
            ->addData($qtdMusicas)
            ->setLabels($generos)
            ->setColors(['#241654', '#8b5cf6', '#c4b5fd', '#5b3fb0', '#a78bfa', '#3b2a80', '#ddd6fe', '#6d28d9'])
            ->setHeight(330);
    }
}
