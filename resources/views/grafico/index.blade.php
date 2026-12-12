@extends('main')
@section('titulo', 'Gráficos')
@section('conteudo')
    <h3 class="titulo mb-4">Nossos <span>Gráficos</span></h3>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="cartao">
                <div class="cartao-topo">Salas mais reservadas</div>
                <div class="cartao-corpo">
                    {!! $reservaSalaChart->container() !!}
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="cartao">
                <div class="cartao-topo">Produtos mais vendidos</div>
                <div class="cartao-corpo">
                    {!! $produtoVendidoChart->container() !!}
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6 mx-auto">
            <div class="cartao">
                <div class="cartao-topo">Músicas por gênero</div>
                <div class="cartao-corpo">
                    {!! $musicaGeneroChart->container() !!}
                </div>
            </div>
        </div>
    </div>

    <script src="{{ $reservaSalaChart->cdn() }}"></script>

    {{ $reservaSalaChart->script() }}
    {{ $produtoVendidoChart->script() }}
    {{ $musicaGeneroChart->script() }}
@stop
