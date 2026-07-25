<?php

namespace App\Domains\ConnectedPlatforms\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\ConnectedPlatforms\Models\ConnectedPlatform;
use App\Domains\Auth\Models\User;


class ConnectedPlatformSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds for ConnectedPlatform.
     *
     * @return void
     */
    public function run(): void
    {
        // Garantir que existam Users para o relacionamento
        // $this->call(\App\Domains\Auth\Seeders\UserSeeder::class);

        // Para usar factories, crie o arquivo de factory correspondente:
        // ConnectedPlatform::factory(10)->create();

        // Criar registros manualmente de exemplo:
        /*
        ConnectedPlatform::create([
            'nome' => 'Exemplo de ConnectedPlatform',
            // Adicione mais campos conforme necessário
        ]);
        */

        // Exemplo com relacionamentos:
        /*
        $relatedModel = RelatedModel::first();
        if ($relatedModel) {
            ConnectedPlatform::create([
                'nome' => 'Exemplo com relação',
                'related_model_id' => $relatedModel->id,
                // Outros campos...
            ]);
        }
        */
    }
}
