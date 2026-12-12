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
        .total { font-size: 13px; font-weight: bold; text-align: right; }
    </style>
</head>

<body>
    <h2>{{ $titulo }}</h2>
    <p>Karaokê &amp; Bar - gerado em {{ $date }}</p>

    <table>
        <tr>
            <th>#</th>
            <th>Cliente</th>
            <th>Data</th>
            <th>Produtos</th>
            <th>Valor total</th>
        </tr>
        @foreach ($dados as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->usuario->nome }}</td>
                <td>{{ $item->data_compra->format('d/m/Y') }}</td>
                <td>
                    @foreach ($item->itens as $itemCompra)
                        {{ $itemCompra->quantidade }}x {{ $itemCompra->produto->nome }}<br>
                    @endforeach
                </td>
                <td>R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <p class="total">Total vendido: R$ {{ number_format($dados->sum('valor_total'), 2, ',', '.') }}</p>
</body>

</html>
