<?php

namespace App\Http\Controllers;

use App\Models\Musica;
use Illuminate\Http\Request;

class MusicaController extends Controller
{
    public function index()
    {
        $dados = Musica::with('playlists')->orderBy('titulo')->get();

        return view('musica.list')->with(['dados' => $dados]);
    }

    function create()
    {
        return view('musica.form');
    }

    function validateForm(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:100',
            'artista' => 'required|max:100',
            'genero' => 'required|in:Sertanejo,Rock,Pop,MPB,Pagode,Metal,Funk,Internacional',
            'idioma' => 'required|in:Português,Inglês,Espanhol',
            'duracao' => ['required', 'regex:/^[0-5]?[0-9]:[0-5][0-9]$/'],
            'link' => 'required|url:http,https|max:150',
        ], [
            'titulo.required' => "O título é obrigatório",
            'titulo.max' => "O título deve ter no máximo :max caracteres",
            'artista.required' => "O artista é obrigatório",
            'artista.max' => "O artista deve ter no máximo :max caracteres",
            'genero.required' => "O gênero é obrigatório",
            'genero.in' => "Gênero inválido",
            'idioma.required' => "O idioma é obrigatório",
            'idioma.in' => "O idioma deve ser Português, Inglês ou Espanhol",
            'duracao.required' => "A duração é obrigatória",
            'duracao.regex' => "A duração deve estar no formato 00:00 (minutos:segundos)",
            'link.required' => "O link da música é obrigatório",
            'link.url' => "O link deve ser um endereço válido, começando com http ou https",
            'link.max' => "O link deve ter no máximo :max caracteres",
        ]);
    }

    function store(Request $request)
    {
        $this->validateForm($request);

        $data = $request->all();

        Musica::create($data);

        return redirect('musica')->with("success", 'Registro Salvo com sucesso!');
    }

    function edit($id) //carrega para form
    {
        $data = Musica::findOrFail($id);

        return view('musica.form')->with(compact('data'));
    }

    function update(Request $request, $id)
    {
        $this->validateForm($request);

        $data = $request->all();

        Musica::findOrFail($id)->update($data);

        return redirect('musica')->with("success", 'Registro Atualizado com sucesso!');
    }

    function destroy($id)
    {
        $musica = Musica::findOrFail($id);

        if ($musica->playlists->count() > 0) {
            return redirect('musica')->with("error", "Não é possível remover a música
                    $musica->titulo, pois ela está em uma playlist!");
        }

        $musica->delete();

        return redirect('musica')->with("success", 'Registro removido com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:titulo,artista,genero,idioma',
        ], [
            'tipo.required' => "Selecione o campo da busca",
            'tipo.in' => "Campo de busca inválido",
        ]);

        if (!empty($request->valor)) {
            $dados = Musica::with('playlists')->where(
                $request->tipo,
                'like',
                "%$request->valor%"
            )->orderBy('titulo')->get();
        } else {
            $dados = Musica::with('playlists')->orderBy('titulo')->get();
        }

        return view('musica.list', compact('dados'));
    }
}
