<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function autenticar(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'senha' => 'required',
        ], [
            'email.required' => "O e-mail é obrigatório",
            'email.email' => "O e-mail deve ser válido",
            'senha.required' => "A senha é obrigatória",
        ]);

        $usuario = Usuario::where('email', $request->email)
            ->where('tipo', 'Funcionário')
            ->first();

        if ($usuario && Hash::check($request->senha, $usuario->senha)) {
            $request->session()->regenerate();

            session([
                'usuario_id' => $usuario->id,
                'usuario_nome' => $usuario->nome,
            ]);

            return redirect('/')->with('success', 'Bem-vindo, ' . $usuario->nome . '!');
        }

        return redirect('login')->withInput($request->only('email'))
            ->with('error', 'E-mail ou senha inválidos.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login')->with('success', 'Você saiu do sistema.');
    }
}
