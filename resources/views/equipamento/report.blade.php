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
            <th>Sala</th>
            <th>#</th>
            <th>Equipamento</th>
            <th>Tipo</th>
            <th>Marca</th>
            <th>Status</th>
        </tr>
        @foreach ($dados as $item)
            <tr>
                <td>{{ $item->sala->id }} - {{ $item->sala->tipo }}</td>
                <td>{{ $item->id }}</td>
                <td>{{ $item->nome }}</td>
                <td>{{ $item->tipo }}</td>
                <td>{{ $item->marca }}</td>
                <td>{{ $item->status }}</td>
            </tr>
        @endforeach
    </table>

    <p>Total de equipamentos: {{ $dados->count() }}</p>
    <p>Funcionando: {{ $dados->where('status', 'Funcionando')->count() }} |
        Em manutenção: {{ $dados->where('status', 'Em manutenção')->count() }} |
        Inativo: {{ $dados->where('status', 'Inativo')->count() }}</p>
</body>

</html>
