<?php

namespace App\Domains\Connections\Requests;

use App\Domains\Shared\Requests\BaseFormRequest;

class FriendshipRequest extends BaseFormRequest
{
    public function base(): array
    {
        return [
            'user_id' => ['required'],
            'friend_id' => ['required'],
            'status' => ['required', 'in:pending,accepted,blocked'],
            'match_percentage' => ['nullable', 'integer'],
            'user_id' => ['required', 'ulid', 'exists:useres,id'],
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
