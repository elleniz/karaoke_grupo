<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Usuario::create([
            'nome' => 'Administrador',
            'cpf' => '000.000.000-00',
            'endereco' => 'Rua do Karaokê, 100',
            'data_nascimento' => '1990-01-01',
            'telefone' => '(49) 99999-0000',
            'email' => 'admin@karaoke.com',
            'senha' => Hash::make('admin123'),
            'tipo' => 'Funcionário',
        ]);

        Usuario::factory()->count(6)->create();
    }
}
