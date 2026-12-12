@extends('main')
@section('titulo', 'Login - Karaokê & Bar')
@section('conteudo')
    <h3 class="titulo mb-4 text-center">Área do <span>Funcionário</span></h3>

    <div class="cartao col-12 col-md-7 col-lg-5 mx-auto">
        <div class="cartao-topo">Entre com seu e-mail e senha</div>
        <div class="cartao-corpo">
            <form action="{{ route('login.autenticar') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control">
                </div>
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-violeta">Entrar</button>
                </div>
            </form>
        </div>
    </div>
@stop
