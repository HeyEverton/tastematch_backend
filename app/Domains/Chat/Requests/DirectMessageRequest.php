<?php

namespace App\Domains\Chat\Requests;

use App\Domains\Shared\Requests\BaseFormRequest;

class DirectMessageRequest extends BaseFormRequest
{
    public function base(): array
    {
        return [
            'conversation_id' => ['required'],
            'sender_id' => ['required'],
            'message_text' => ['required', 'string'],
            'is_read' => ['nullable', 'boolean'],
            'conversation_id' => ['required', 'ulid', 'exists:conversations,id'],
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
