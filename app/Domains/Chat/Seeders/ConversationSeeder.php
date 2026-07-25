<?php

namespace App\Domains\Chat\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\Chat\Models\Conversation;
use App\Domains\Auth\Models\User;


class ConversationSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds for Conversation.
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
        // Conversation::factory(10)->create();

        // Criar registros manualmente de exemplo:
        /*
        Conversation::create([
            'nome' => 'Exemplo de Conversation',
            // Adicione mais campos conforme necessário
        ]);
        */

        // Exemplo com relacionamentos:
        /*
        $relatedModel = RelatedModel::first();
        if ($relatedModel) {
            Conversation::create([
                'nome' => 'Exemplo com relação',
                'related_model_id' => $relatedModel->id,
                // Outros campos...
            ]);
        }
        */
    }
}
