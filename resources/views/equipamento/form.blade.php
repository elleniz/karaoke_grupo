@extends('main')
@section('titulo', 'Formulário de Equipamentos')
@section('conteudo')
    @php
        if (!empty($data->id)) {
            $action = route('equipamento.update', $data->id);
        } else {
            $action = route('equipamento.store');
        }

        $tipos = ['Microfone', 'Caixa de som', 'Televisão', 'Mesa de som', 'Controle'];
        $listaStatus = ['Funcionando', 'Em manutenção', 'Inativo'];
    @endphp

    <h3 class="titulo mb-4">{{ !empty($data->id) ? 'Edite o' : 'Cadastre o' }} <span>Equipamento</span></h3>

    <div class="cartao col-12 col-lg-8 mx-auto">
        <div class="cartao-topo">Preencha o formulário do equipamento</div>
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
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="">Selecione</option>
                            @foreach ($tipos as $tipo)
                                <option value="{{ $tipo }}"
                                    {{ old('tipo', $data->tipo ?? '') == $tipo ? 'selected' : '' }}>
                                    {{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="marca">Marca</label>
                        <input type="text" name="marca" id="marca" class="form-control"
                            value="{{ old('marca', $data->marca ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="sala_id">Sala</label>
                        <select name="sala_id" id="sala_id" class="form-select">
                            <option value="">Selecione</option>
                            @foreach ($salas as $sala)
                                <option value="{{ $sala->id }}"
                                    {{ old('sala_id', $data->sala_id ?? '') == $sala->id ? 'selected' : '' }}>
                                    {{ $sala->id }} - {{ $sala->tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Selecione</option>
                            @foreach ($listaStatus as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $data->status ?? '') == $status ? 'selected' : '' }}>
                                    {{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="foto">Foto</label>
                        @if (!empty($data->foto))
                            <div><img src="{{ asset('storage/' . $data->foto) }}" class="imagem-form mb-2"
                                    alt="{{ $data->nome }}"></div>
                        @endif
                        <input type="file" name="foto" id="foto" class="form-control">
                        <small>PNG, JPG ou JPEG de até 2 MB</small>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="{{ url('equipamento') }}" class="btn btn-indigo">Voltar</a>
                    <button type="submit" class="btn btn-violeta">Salvar</button>
                </div>
            </form>
        </div>
    </div>
@stop
