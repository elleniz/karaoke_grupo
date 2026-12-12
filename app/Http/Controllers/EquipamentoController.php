<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipamentoController extends Controller
{
    public function index()
    {
        $dados = Equipamento::with('sala')->get();

        return view('equipamento.list')->with(['dados' => $dados]);
    }

    function create()
    {
        $salas = Sala::All();

        return view('equipamento.form')->with(compact('salas'));
    }

    function validateForm(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'tipo' => 'required|in:Microfone,Caixa de som,Televisão,Mesa de som,Controle',
            'marca' => 'required|max:50',
            'sala_id' => 'required|exists:salas,id',
            'status' => 'required|in:Funcionando,Em manutenção,Inativo',
            'foto' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'nome.required' => "O nome é obrigatório",
            'nome.max' => "O nome deve ter no máximo :max caracteres",
            'tipo.required' => "O tipo é obrigatório",
            'tipo.in' => "Tipo de equipamento inválido",
            'marca.required' => "A marca é obrigatória",
            'marca.max' => "A marca deve ter no máximo :max caracteres",
            'sala_id.required' => "A sala é obrigatória",
            'sala_id.exists' => "A sala selecionada não existe",
            'status.required' => "O status é obrigatório",
            'status.in' => "O status deve ser Funcionando, Em manutenção ou Inativo",
            'foto.image' => "O arquivo deve ser uma imagem",
            'foto.mimes' => "A foto deve ser PNG, JPG ou JPEG",
            'foto.max' => "A foto deve ter no máximo 2 MB",
        ]);
    }

    function salvarFoto($foto)
    {
        $nome_imagem = date('YmdHis') . "." . $foto->extension();
        $diretorio = "imagem/equipamento/";

        $foto->storeAs($diretorio, $nome_imagem, 'public');

        return $diretorio . $nome_imagem;
    }

    function store(Request $request)
    {
        $this->validateForm($request);

        $data = $request->all();
        $foto = $request->file('foto');

        if ($foto) {
            $data['foto'] = $this->salvarFoto($foto);
        }

        Equipamento::create($data);

        return redirect('equipamento')->with("success", 'Registro Salvo com sucesso!');
    }

    function edit($id)
    {
        $data = Equipamento::findOrFail($id);
        $salas = Sala::All();

        return view('equipamento.form')->with(compact('data', 'salas'));
    }

    function update(Request $request, $id)
    {
        $this->validateForm($request);

        $equipamento = Equipamento::findOrFail($id);
        $data = $request->all();
        $foto = $request->file('foto');

        if ($foto) {
            if ($equipamento->foto) {
                Storage::disk('public')->delete($equipamento->foto);
            }
            $data['foto'] = $this->salvarFoto($foto);
        }

        $equipamento->update($data);

        return redirect('equipamento')->with("success", 'Registro Atualizado com sucesso!');
    }

    function destroy($id)
    {
        $equipamento = Equipamento::findOrFail($id);

        if ($equipamento->foto) {
            Storage::disk('public')->delete($equipamento->foto);
        }

        $equipamento->delete();

        return redirect('equipamento')->with("success", 'Registro removido com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:nome,tipo,marca,sala,status',
        ], [
            'tipo.required' => "Selecione o campo da busca",
            'tipo.in' => "Campo de busca inválido",
        ]);

        $busca = Equipamento::with('sala');

        if (!empty($request->valor)) {
            if ($request->tipo == 'sala') {
                $busca->whereHas('sala', function ($query) use ($request) {
                    $query->where('id', $request->valor)
                        ->orWhere('tipo', 'like', "%$request->valor%");
                });
            } else {
                $busca->where($request->tipo, 'like', "%$request->valor%");
            }
        }

        $dados = $busca->get();

        return view('equipamento.list', compact('dados'));
    }
}
