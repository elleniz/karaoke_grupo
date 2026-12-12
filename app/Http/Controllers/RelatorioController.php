<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Equipamento;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;

class RelatorioController extends Controller
{
    public function reservas()
    {
        //pegar as reservas e ordenar pela data e hora
        $dados = Reserva::with(['sala', 'usuario', 'playlist'])
            ->orderBy('data_reserva')
            ->orderBy('horario_inicio')
            ->get();
    
        $data = [
            'titulo' => 'Relatório de Salas Agendadas',
            'date' => date('d/m/Y'),
            'dados' => $dados,
        ];

        $pdf = Pdf::loadView('reserva.report', $data);

        return $pdf->download('relatorio_reservas.pdf');
    }

    public function compras()
    {
        $dados = Compra::with(['usuario', 'itens.produto'])->orderBy('data_compra')->get();

        $data = [
            'titulo' => 'Relatório Financeiro de Compras',
            'date' => date('d/m/Y'),
            'dados' => $dados,
        ];

        $pdf = Pdf::loadView('compra.report', $data);

        return $pdf->download('relatorio_compras.pdf');
    }

    public function equipamentos()
    {
        $dados = Equipamento::with('sala')->orderBy('sala_id')->orderBy('tipo')->get();

        $data = [
            'titulo' => 'Relatório de Equipamentos por Sala',
            'date' => date('d/m/Y'),
            'dados' => $dados,
        ];

        $pdf = Pdf::loadView('equipamento.report', $data);

        return $pdf->download('relatorio_equipamentos.pdf');
    }
}
