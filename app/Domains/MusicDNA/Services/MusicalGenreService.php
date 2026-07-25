<?php

namespace App\Domains\MusicDNA\Services;

use App\Domains\MusicDNA\Models\MusicalGenre;
use App\Domains\Shared\Services\BaseService;

class MusicalGenreService extends BaseService
{
    public function __construct(private readonly MusicalGenre $musicalGenre)
    {
        $this->setModel($this->musicalGenre);
    }

    // 👉 methods
    
}
