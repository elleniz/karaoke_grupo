<?php

namespace App\Http\Controllers;
use App\Models\Musica;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaylistController extends Controller
{
    public function index()
    {
        $dados = Playlist::with('reserva.usuario', 'musicas')->get();

        return view('playlist.list')->with(['dados' => $dados]);
    }

    function create()
    {
        $catalogo = Musica::orderBy('artista')->orderBy('titulo')->get();

        return view('playlist.form')->with(compact('catalogo'));
    }

    function validateForm(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:120',
            'genero' => 'required|max:50',
            'link' => 'required|url:http,https|max:150',
            'musicas_ids' => 'required_without:nova_musica|array',
            'musicas_ids.*' => 'exists:musicas,id',
            'nova_titulo' => 'required_if:nova_musica,1|nullable|max:100',
            'nova_artista' => 'required_if:nova_musica,1|nullable|max:100',
            'nova_genero' => 'required_if:nova_musica,1|nullable|in:Sertanejo,Rock,Pop,MPB,Pagode,Metal,Funk,Internacional',
            'nova_idioma' => 'required_if:nova_musica,1|nullable|in:Português,Inglês,Espanhol',
            'nova_duracao' => ['required_if:nova_musica,1', 'nullable', 'regex:/^[0-5]?[0-9]:[0-5][0-9]$/'],
            'nova_link' => 'required_if:nova_musica,1|nullable|url:http,https|max:150',
            'capa' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'nome.required' => "O nome é obrigatório",
            'nome.max' => "O nome deve ter no máximo :max caracteres",
            'genero.required' => "O gênero é obrigatório",
            'genero.max' => "O gênero deve ter no máximo :max caracteres",
            'link.required' => "O link é obrigatório",
            'link.url' => "O link deve ser um endereço válido, começando com http ou https",
            'link.max' => "O link deve ter no máximo :max caracteres",
            'musicas_ids.required_without' => "Selecione pelo menos uma música ou cadastre uma nova",
            'musicas_ids.*.exists' => "Uma das músicas selecionadas não existe",
            'nova_titulo.required_if' => "Informe o título da música nova",
            'nova_titulo.max' => "O título deve ter no máximo :max caracteres",
            'nova_artista.required_if' => "Informe o artista da música nova",
            'nova_artista.max' => "O artista deve ter no máximo :max caracteres",
            'nova_genero.required_if' => "Informe o gênero da música nova",
            'nova_genero.in' => "Gênero da música nova inválido",
            'nova_idioma.required_if' => "Informe o idioma da música nova",
            'nova_idioma.in' => "O idioma deve ser Português, Inglês ou Espanhol",
            'nova_duracao.required_if' => "Informe a duração da música nova",
            'nova_duracao.regex' => "A duração deve estar no formato 00:00 (minutos:segundos)",
            'nova_link.required_if' => "Informe o link da música nova",
            'nova_link.url' => "O link da música deve começar com http ou https",
            'nova_link.max' => "O link da música deve ter no máximo :max caracteres",
            'capa.image' => "O arquivo deve ser uma imagem",
            'capa.mimes' => "A capa deve ser PNG, JPG ou JPEG",
            'capa.max' => "A capa deve ter no máximo 2 MB",
        ]);
    }

    function salvarCapa($capa) 
    {
        $nome_imagem = date('YmdHis') . "." . $capa->extension();
        $diretorio = "imagem/playlist/";

        $capa->storeAs($diretorio, $nome_imagem, 'public');

        return $diretorio . $nome_imagem;
    }

    function musicaRepetida(Request $request) 
    {
        if (!$request->nova_musica) {
            return false;
        }

        return Musica::where('titulo', $request->nova_titulo) //procura a musica no banco e ve se ela ja a la
            ->where('artista', $request->nova_artista)
            ->exists();
    }

    function montarMusicas(Request $request)
    {
        $musicas = $request->musicas_ids ?? [];

        if ($request->nova_musica) { //aquela parte de criar musica nova
            $nova = Musica::create([
                'titulo' => $request->nova_titulo,
                'artista' => $request->nova_artista,
                'genero' => $request->nova_genero,
                'idioma' => $request->nova_idioma,
                'duracao' => $request->nova_duracao,
                'link' => $request->nova_link,
            ]);

            $musicas[] = $nova->id; //adiciona o id da nova musica na lista
        }

        return $musicas;
    }

    function store(Request $request)
    {
        $this->validateForm($request);

        if ($this->musicaRepetida($request)) { //verifica se a musica nova ja ta cadastrada
            return back()->withInput()->with("error", "Essa música já está cadastrada, selecione ela na lista");
        }

        $musicas = $this->montarMusicas($request); //pega a lista das musicas q foram selecionadas 

        $data = $request->all();
        $capa = $request->file('capa');

        if ($capa) { //se tem capa salva
            $data['capa'] = $this->salvarCapa($capa);
        }

        $playlist = Playlist::create($data);
        $playlist->musicas()->sync($musicas); //sincroniza os id das musicas com a playlist p ficar na tabela de relacionamento

        return redirect('playlist')->with("success", 'Registro Salvo com sucesso!');
    }

    function edit($id)
    {//busca uma playlist e carrega no form
        $data = Playlist::findOrFail($id);
        $catalogo = Musica::orderBy('artista')->orderBy('titulo')->get();

        return view('playlist.form')->with(compact('data', 'catalogo'));
    }

    function update(Request $request, $id)
    {
        $this->validateForm($request);

        if ($this->musicaRepetida($request)) { //verifica se a nova musica ta cadastrada
            return back()->withInput()->with("error", "Essa música já está cadastrada, selecione ela na lista");
        }

        $musicas = $this->montarMusicas($request); //pega a lista das musicas q foram selecionadas

        $playlist = Playlist::findOrFail($id);
        $data = $request->all();
        $capa = $request->file('capa');

        if ($capa) { //se tem capa salva
            if ($playlist->capa) {
                Storage::disk('public')->delete($playlist->capa);
            }
            $data['capa'] = $this->salvarCapa($capa);
        }

        $playlist->update($data);
        $playlist->musicas()->sync($musicas); //sincroniza os id das musicas com a playlist p ficar na tabela de relacionamento

        return redirect('playlist')->with("success", 'Registro Atualizado com sucesso!');
    }

    function destroy($id)
    {
        $playlist = Playlist::findOrFail($id);

        if ($playlist->reserva) { //nao da pra excluir playlist associada a uma reserva
            return redirect('playlist')->with("error", "Não é possível remover a playlist
                    $playlist->nome, pois ela está associada a uma reserva!");
        }

        if ($playlist->capa) { //se apagar a playlist, apaga a capa tambem
            Storage::disk('public')->delete($playlist->capa);
        }

        $playlist->musicas()->detach(); //desfaz os relacionamentos da playlist com as musicas na tabela de relacionamento
        $playlist->delete();

        return redirect('playlist')->with("success", 'Registro removido com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:nome,genero,musica',
        ], [
            'tipo.required' => "Selecione o campo da busca",
            'tipo.in' => "Campo de busca inválido",
        ]);

        $busca = Playlist::with('reserva.usuario', 'musicas');

        if (!empty($request->valor)) {
            if ($request->tipo == 'musica') {
                $busca->whereHas('musicas', function ($query) use ($request) {
                    $query->where('titulo', 'like', "%$request->valor%")
                        ->orWhere('artista', 'like', "%$request->valor%");
                });
            } else {
                $busca->where($request->tipo, 'like', "%$request->valor%");
            }
        }

        $dados = $busca->get();

        return view('playlist.list', compact('dados'));
    }
}
