@extends('main')
@section('titulo', 'Formulário de Playlists')
@section('conteudo')
    @php
        if (!empty($data->id)) {
            $action = route('playlist.update', $data->id);
        } else {
            $action = route('playlist.store');
        }

        $selecionadas = old('musicas_ids', !empty($data->id) ? $data->musicas->pluck('id')->toArray() : []);
        $novaMusica = old('nova_musica');

        $generos = ['Sertanejo', 'Rock', 'Pop', 'MPB', 'Pagode', 'Metal', 'Funk', 'Internacional'];
        $idiomas = ['Português', 'Inglês', 'Espanhol'];
    @endphp

    <h3 class="titulo mb-4">{{ !empty($data->id) ? 'Edite a' : 'Cadastre a' }} <span>Playlist</span></h3>

    <div class="cartao col-12 col-lg-8 mx-auto">
        <div class="cartao-topo">Preencha o formulário da playlist</div>
        <div class="cartao-corpo">
            <form action="{{ $action }}" method="post" enctype="multipart/form-data">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" class="form-control"
                            value="{{ old('nome', $data->nome ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="genero">Gênero</label>
                        <input type="text" name="genero" id="genero" class="form-control"
                            value="{{ old('genero', $data->genero ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label for="link">Link</label>
                        <input type="url" name="link" id="link" class="form-control" placeholder="https://"
                            value="{{ old('link', $data->link ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label>Músicas</label>
                        <div class="selecao-musicas">
                            @foreach ($catalogo as $musica)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="musicas_ids[]"
                                        value="{{ $musica->id }}" id="musica{{ $musica->id }}"
                                        {{ in_array($musica->id, $selecionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="musica{{ $musica->id }}">
                                        {{ $musica->artista }} - {{ $musica->titulo }}
                                        <small>({{ $musica->genero }}, {{ $musica->duracao }})</small>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <small>Marque as músicas da playlist</small>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="nova_musica" value="1"
                                id="nova_musica" data-bs-toggle="collapse" data-bs-target="#campos-nova-musica"
                                {{ $novaMusica ? 'checked' : '' }}>
                            <label class="form-check-label" for="nova_musica">
                                A música não está na lista? Cadastre uma nova
                            </label>
                        </div>
                    </div>
                    <div class="col-12 collapse {{ $novaMusica ? 'show' : '' }}" id="campos-nova-musica">
                        <div class="row g-3 nova-musica">
                            <div class="col-12 col-md-6">
                                <label for="nova_titulo">Título</label>
                                <input type="text" name="nova_titulo" id="nova_titulo" class="form-control"
                                    value="{{ old('nova_titulo') }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="nova_artista">Artista</label>
                                <input type="text" name="nova_artista" id="nova_artista" class="form-control"
                                    value="{{ old('nova_artista') }}">
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="nova_genero">Gênero</label>
                                <select name="nova_genero" id="nova_genero" class="form-select">
                                    <option value="">Selecione</option>
                                    @foreach ($generos as $genero)
                                        <option value="{{ $genero }}"
                                            {{ old('nova_genero') == $genero ? 'selected' : '' }}>{{ $genero }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="nova_idioma">Idioma</label>
                                <select name="nova_idioma" id="nova_idioma" class="form-select">
                                    <option value="">Selecione</option>
                                    @foreach ($idiomas as $idioma)
                                        <option value="{{ $idioma }}"
                                            {{ old('nova_idioma') == $idioma ? 'selected' : '' }}>{{ $idioma }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="nova_duracao">Duração</label>
                                <input type="text" name="nova_duracao" id="nova_duracao" class="form-control"
                                    placeholder="03:45" value="{{ old('nova_duracao') }}">
                            </div>
                            <div class="col-12">
                                <label for="nova_link">Link da música</label>
                                <input type="url" name="nova_link" id="nova_link" class="form-control"
                                    placeholder="https://" value="{{ old('nova_link') }}">
                                <small>A música nova também fica salva no cadastro de Músicas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="capa">Capa</label>
                        @if (!empty($data->capa))
                            <div><img src="{{ asset('storage/' . $data->capa) }}" class="imagem-form mb-2"
                                    alt="{{ $data->nome }}"></div>
                        @endif
                        <input type="file" name="capa" id="capa" class="form-control">
                        <small>PNG, JPG ou JPEG de até 2 MB</small>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="{{ url('playlist') }}" class="btn btn-indigo">Voltar</a>
                    <button type="submit" class="btn btn-violeta">Salvar</button>
                </div>
            </form>
        </div>
    </div>
@stop
