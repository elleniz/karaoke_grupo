<?php

namespace Database\Factories;

use App\Models\Equipamento;
use App\Models\Sala;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipamento>
 */
class EquipamentoFactory extends Factory
{

    public function definition(): array
    {
        $modelos = [
            'Microfone' => ['Shure SM58', 'Shure', 'Sennheiser E835', 'Sennheiser'],
            'Caixa de som' => ['JBL EON 712', 'JBL', 'Caixa ativa 15 pol', 'Oneal'],
            'Televisão' => ['Smart TV 55 pol', 'Samsung', 'Smart TV 50 pol', 'LG'],
            'Mesa de som' => ['Mesa Yamaha MG10', 'Yamaha', 'Mesa Behringer Xenyx', 'Behringer'],
            'Controle' => ['Controle do karaokê', 'Videoke', 'Controle da TV', 'Samsung'],
        ];

        $tipo = fake()->randomElement(array_keys($modelos));
        $indice = fake()->randomElement([0, 2]);

        return [
            'nome' => $modelos[$tipo][$indice],
            'tipo' => $tipo,
            'marca' => $modelos[$tipo][$indice + 1],
            'sala_id' => Sala::All()->random()->id,
            'status' => fake()->randomElement(['Funcionando', 'Funcionando', 'Funcionando', 'Em manutenção', 'Inativo']),
        ];
    }
}
