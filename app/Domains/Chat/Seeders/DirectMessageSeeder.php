<?php

namespace App\Domains\Chat\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\Chat\Models\DirectMessage;
use App\Domains\Chat\Models\Conversation;
use App\Domains\Auth\Models\User;


class DirectMessageSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds for DirectMessage.
     *
     * @return void
     */
    public function run(): void
    {
        // Garantir que existam Conversations para o relacionamento
        // $this->call(\App\Domains\Chat\Seeders\ConversationSeeder::class);

        // Garantir que existam Users para o relacionamento
        // $this->call(\App\Domains\Auth\Seeders\UserSeeder::class);

        // Para usar factories, crie o arquivo de factory correspondente:
        // DirectMessage::factory(10)->create();

        // Criar registros manualmente de exemplo:
        /*
        DirectMessage::create([
            'nome' => 'Exemplo de DirectMessage',
            // Adicione mais campos conforme necessário
        ]);
        */

        // Exemplo com relacionamentos:
        /*
        $relatedModel = RelatedModel::first();
        if ($relatedModel) {
            DirectMessage::create([
                'nome' => 'Exemplo com relação',
                'related_model_id' => $relatedModel->id,
                // Outros campos...
            ]);
        }
        */
    }
}
