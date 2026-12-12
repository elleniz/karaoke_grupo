<?php

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\Sala;
use Illuminate\Database\Seeder;

class EquipamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Sala::All() as $sala) {
            Equipamento::create([
                'nome' => 'Super microfone',
                'tipo' => 'Microfone',
                'marca' => 'Super',
                'sala_id' => $sala->id,
                'status' => 'Funcionando',
            ]);

            Equipamento::create([
                'nome' => 'Caixa de som master',
                'tipo' => 'Caixa de som',
                'marca' => 'Master',
                'sala_id' => $sala->id,
                'status' => 'Funcionando',
            ]);

            Equipamento::create([
                'nome' => 'Televisão Smart',
                'tipo' => 'Televisão',
                'marca' => 'Inteligente',
                'sala_id' => $sala->id,
                'status' => 'Funcionando',
            ]);

            Equipamento::create([
                'nome' => 'Controle remoto da TV',
                'tipo' => 'Controle remoto',
                'marca' => 'Inteligente',
                'sala_id' => $sala->id,
                'status' => 'Funcionando',
            ]);
        }

        Equipamento::factory()->count(6)->create();
    }
}
