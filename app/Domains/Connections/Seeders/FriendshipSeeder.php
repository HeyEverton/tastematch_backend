<?php

namespace App\Domains\Connections\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\Connections\Models\Friendship;
use App\Domains\Auth\Models\User;


class FriendshipSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds for Friendship.
     *
     * @return void
     */
    public function run(): void
    {
        // Garantir que existam Users para o relacionamento
        // $this->call(\App\Domains\Auth\Seeders\UserSeeder::class);

        // Garantir que existam Users para o relacionamento
        // $this->call(\App\Domains\Auth\Seeders\UserSeeder::class);

        // Para usar factories, crie o arquivo de factory correspondente:
        // Friendship::factory(10)->create();

        // Criar registros manualmente de exemplo:
        /*
        Friendship::create([
            'nome' => 'Exemplo de Friendship',
            // Adicione mais campos conforme necessário
        ]);
        */

        // Exemplo com relacionamentos:
        /*
        $relatedModel = RelatedModel::first();
        if ($relatedModel) {
            Friendship::create([
                'nome' => 'Exemplo com relação',
                'related_model_id' => $relatedModel->id,
                // Outros campos...
            ]);
        }
        */
    }
}
