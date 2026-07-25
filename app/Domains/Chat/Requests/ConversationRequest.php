<?php

namespace App\Domains\Chat\Requests;

use App\Domains\Shared\Requests\BaseFormRequest;

class ConversationRequest extends BaseFormRequest
{
    public function base(): array
    {
        return [
            'user_one_id' => ['required'],
            'user_two_id' => ['required'],
            'last_message_at' => ['nullable', 'date'],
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
