<?php

namespace App\Domains\ConnectedPlatforms\Requests;

use App\Domains\Shared\Requests\BaseFormRequest;

class ConnectedPlatformRequest extends BaseFormRequest
{
    public function base(): array
    {
        return [
            'user_id' => ['required'],
            'platform_name' => ['required', 'in:spotify,apple_music,deezer,youtube_music'],
            'platform_user_id' => ['nullable', 'string', 'max:150'],
            'access_token' => ['nullable', 'string'],
            'refresh_token' => ['nullable', 'string'],
            'expires_at' => ['nullable', 'date'],
            'is_connected' => ['nullable', 'boolean'],
            'user_id' => ['required', 'ulid', 'exists:useres,id'],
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
