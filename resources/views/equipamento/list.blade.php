@extends('main')
@section('titulo', 'Listagem de Equipamentos')
@section('conteudo')
    <h3 class="titulo mb-4">Nossos <span>Equipamentos</span></h3>

    <div class="cartao">
        <div class="cartao-topo">Listagem de equipamentos</div>
        <div class="cartao-corpo">
            <form action="{{ route('equipamento.search') }}" method="post">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="tipo">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="nome">Nome</option>
                            <option value="tipo">Tipo</option>
                            <option value="marca">Marca</option>
                            <option value="sala">Sala</option>
                            <option value="status">Status</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="valor">Valor</label>
                        <input type="text" name="valor" id="valor" placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-violeta">Buscar</button>
                        <a href="{{ url('equipamento/create') }}" class="btn btn-indigo">Novo</a>
                        <a href="{{ url('equipamento/report') }}" class="btn btn-indigo">Relatório</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Sala</th>
                            <th scope="col">Status</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dados as $item)
                            <tr>
                                <th scope='row'>{{ $item->id }}</th>
                                <td>
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="miniatura"
                                            alt="{{ $item->nome }}">
                                    @else
                                        <span class="sem-imagem">Sem foto</span>
                                    @endif
                                </td>
                                <td>{{ $item->nome }}</td>
                                <td>{{ $item->tipo }}</td>
                                <td>{{ $item->marca }}</td>
                                <td>{{ $item->sala->id }} - {{ $item->sala->tipo }}</td>
                                <td>{{ $item->status }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a class='btn btn-indigo btn-sm' title='Editar'
                                            href="{{ route('equipamento.edit', $item->id) }}">Editar</a>
                                        <form action="{{ route('equipamento.destroy', $item->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class='btn btn-violeta btn-sm' title='Excluir'
                                                onclick="return confirm('Deseja Excluir?')">Deletar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
