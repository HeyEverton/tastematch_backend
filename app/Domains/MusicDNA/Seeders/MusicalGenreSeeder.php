<?php

namespace App\Domains\MusicDNA\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\MusicDNA\Models\MusicalGenre;


class MusicalGenreSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds for MusicalGenre.
     *
     * @return void
     */
    public function run(): void
    {
        // Para usar factories, crie o arquivo de factory correspondente:
        // MusicalGenre::factory(10)->create();

        // Criar registros manualmente de exemplo:
        /*
        MusicalGenre::create([
            'nome' => 'Exemplo de MusicalGenre',
            // Adicione mais campos conforme necessário
        ]);
        */

        // Exemplo com relacionamentos:
        /*
        $relatedModel = RelatedModel::first();
        if ($relatedModel) {
            MusicalGenre::create([
                'nome' => 'Exemplo com relação',
                'related_model_id' => $relatedModel->id,
                // Outros campos...
            ]);
        }
        */
    }
}
