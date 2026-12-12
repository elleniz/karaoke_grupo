@extends('main')
@section('titulo', 'Formulário de Músicas')
@section('conteudo')
    @php
        if (!empty($data->id)) {
            $action = route('musica.update', $data->id);
        } else {
            $action = route('musica.store');
        }

        $generos = ['Sertanejo', 'Rock', 'Pop', 'MPB', 'Pagode', 'Metal', 'Funk', 'Internacional'];
        $idiomas = ['Português', 'Inglês', 'Espanhol'];
    @endphp

    <h3 class="titulo mb-4">{{ !empty($data->id) ? 'Edite a' : 'Cadastre a' }} <span>Música</span></h3>

    <div class="cartao col-12 col-lg-8 mx-auto">
        <div class="cartao-topo">Preencha o formulário da música</div>
        <div class="cartao-corpo">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="titulo">Título</label>
                        <input type="text" name="titulo" id="titulo" class="form-control"
                            value="{{ old('titulo', $data->titulo ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="artista">Artista</label>
                        <input type="text" name="artista" id="artista" class="form-control"
                            value="{{ old('artista', $data->artista ?? '') }}">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="genero">Gênero</label>
                        <select name="genero" id="genero" class="form-select">
                            <option value="">Selecione</option>
                            @foreach ($generos as $genero)
                                <option value="{{ $genero }}"
                                    {{ old('genero', $data->genero ?? '') == $genero ? 'selected' : '' }}>
                                    {{ $genero }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="idioma">Idioma</label>
                        <select name="idioma" id="idioma" class="form-select">
                            <option value="">Selecione</option>
                            @foreach ($idiomas as $idioma)
                                <option value="{{ $idioma }}"
                                    {{ old('idioma', $data->idioma ?? '') == $idioma ? 'selected' : '' }}>
                                    {{ $idioma }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="duracao">Duração</label>
                        <input type="text" name="duracao" id="duracao" class="form-control" placeholder="03:45"
                            value="{{ old('duracao', $data->duracao ?? '') }}">
                        <small>Minutos e segundos, ex: 03:45</small>
                    </div>
                    <div class="col-12">
                        <label for="link">Link</label>
                        <input type="url" name="link" id="link" class="form-control" placeholder="https://"
                            value="{{ old('link', $data->link ?? '') }}">
                        <small>Endereço para ouvir a música, como YouTube ou Spotify</small>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="{{ url('musica') }}" class="btn btn-indigo">Voltar</a>
                    <button type="submit" class="btn btn-violeta">Salvar</button>
                </div>
            </form>
        </div>
    </div>
@stop
