<?php

namespace App\Domains\MusicDNA\Controllers;

use App\Domains\Shared\Controller\BaseController;
use Illuminate\Http\Request;

use App\Domains\MusicDNA\Services\MusicalGenreService;
use App\Domains\MusicDNA\Requests\MusicalGenreRequest;

class MusicalGenreController extends BaseController
{
    public function __construct(private readonly MusicalGenreService $service)
    {
        $this->setACL('musicdna', [
            'list' => ['musicdna.index'],
            'create' => ['musicdna.store'],
            'edit'=> ['musicdna.update'],
            'delete' => ['musicdna.destroy']
        ]);
        parent::__construct();
        $this->setService($this->service);
        $this->setRequest('request', MusicalGenreRequest::class);
    }

    // 👉 methods
    
}
