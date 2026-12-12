<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class ReservaSalaChart
{
    public function build(): \ArielMejiaDev\LarapexCharts\PieChart
    {
        $reservasPorSala = DB::table('reservas')
            ->join('salas', 'salas.id', '=', 'reservas.sala_id')
            ->select('salas.id', 'salas.tipo', DB::raw('count(1) as qtd_reservas'))
            ->where('reservas.status', '!=', 'Cancelada')
            ->groupBy('salas.id', 'salas.tipo')
            ->orderBy('qtd_reservas', 'desc')
            ->get();

        $nomeSalas = [];
        $qtdReservas = [];

        foreach ($reservasPorSala as $item) {
            $nomeSalas[] = 'Sala ' . $item->id . ' - ' . $item->tipo;
            $qtdReservas[] = $item->qtd_reservas;
        }

        return (new LarapexChart)->pieChart()
            ->setTitle('Reservas por sala')
            ->setSubtitle('Sem contar as reservas canceladas')
            ->addData($qtdReservas)
            ->setLabels($nomeSalas)
            ->setColors(['#241654', '#8b5cf6', '#c4b5fd', '#5b3fb0', '#a78bfa', '#3b2a80'])
            ->setHeight(330);
    }
}
