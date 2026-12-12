@extends('main')
@section('titulo', 'Listagem de Músicas')
@section('conteudo')
    <h3 class="titulo mb-4">Nossas <span>Músicas</span></h3>

    <div class="cartao">
        <div class="cartao-topo">Listagem de músicas</div>
        <div class="cartao-corpo">
            <form action="{{ route('musica.search') }}" method="post">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="tipo">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="titulo">Título</option>
                            <option value="artista">Artista</option>
                            <option value="genero">Gênero</option>
                            <option value="idioma">Idioma</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="valor">Valor</label>
                        <input type="text" name="valor" id="valor" placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-12 col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-violeta">Buscar</button>
                        <a href="{{ url('musica/create') }}" class="btn btn-indigo">Novo</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Título</th>
                            <th scope="col">Artista</th>
                            <th scope="col">Gênero</th>
                            <th scope="col">Idioma</th>
                            <th scope="col">Duração</th>
                            <th scope="col">Link</th>
                            <th scope="col">Playlists</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dados as $item)
                            <tr>
                                <th scope='row'>{{ $item->id }}</th>
                                <td>{{ $item->titulo }}</td>
                                <td>{{ $item->artista }}</td>
                                <td>{{ $item->genero }}</td>
                                <td>{{ $item->idioma }}</td>
                                <td>{{ $item->duracao }}</td>
                                <td>
                                    @if ($item->link)
                                        <a href="{{ $item->link }}" target="_blank" rel="noopener">Ouvir</a>
                                    @endif
                                </td>
                                <td>
                                    @forelse ($item->playlists as $playlist)
                                        <div>{{ $playlist->nome }}</div>
                                    @empty
                                        <span class="sem-imagem">Nenhuma</span>
                                    @endforelse
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a class='btn btn-indigo btn-sm' title='Editar'
                                            href="{{ route('musica.edit', $item->id) }}">Editar</a>
                                        <form action="{{ route('musica.destroy', $item->id) }}" method="post">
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
