<?php

namespace App\Domains\MusicDNA\Requests;

use App\Domains\Shared\Requests\BaseFormRequest;

class MusicalGenreRequest extends BaseFormRequest
{
    public function base(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100'],
        ];
    }

    public function view(): array
    {
        return [];
    }

    public function store(): array
    {
        return [];
    }

    public function update(): array
    {
        return [];
    }

    public function destroy(): array
    {
        return [];
    }
}
