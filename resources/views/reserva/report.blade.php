<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #241654; }
        h2 { color: #8b5cf6; margin-bottom: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #241654; color: #f3eeff; }
        th, td { border: 1px solid #8b5cf6; padding: 5px; }
        tr:nth-child(even) td { background-color: #f3eeff; }
    </style>
</head>

<body>
    <h2>{{ $titulo }}</h2>
    <p>Karaokê &amp; Bar - gerado em {{ $date }}</p>

    <table>
        <tr>
            <th>#</th>
            <th>Cliente</th>
            <th>Sala</th>
            <th>Playlist</th>
            <th>Data</th>
            <th>Horário</th>
            <th>Pessoas</th>
            <th>Status</th>
        </tr>
        @foreach ($dados as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->usuario->nome }}</td>
                <td>{{ $item->sala->id }} - {{ $item->sala->tipo }}</td>
                <td>{{ $item->playlist->nome ?? 'Sem playlist' }}</td>
                <td>{{ $item->data_reserva->format('d/m/Y') }}</td>
                <td>{{ substr($item->horario_inicio, 0, 5) }} às {{ substr($item->horario_fim, 0, 5) }}</td>
                <td>{{ $item->quantidade_pessoas }}</td>
                <td>{{ $item->status }}</td>
            </tr>
        @endforeach
    </table>

    <p>Total de reservas: {{ $dados->count() }}</p>
</body>

</html>
