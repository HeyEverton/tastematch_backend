<?php

namespace App\Domains\Chat\Services;

use App\Domains\Chat\Models\Conversation;
use App\Domains\Shared\Services\BaseService;

class ConversationService extends BaseService
{
    public function __construct(private readonly Conversation $conversation)
    {
        $this->setModel($this->conversation);
    }

    // 👉 methods
    public function listarUser($options) {
		$data = \App\Domains\Auth\Models\User::query()->paginate($options['per_page'] ?? 15);
		return $data->items();
	}

	public function listarUser($options) {
		$data = \App\Domains\Auth\Models\User::query()->paginate($options['per_page'] ?? 15);
		return $data->items();
	}
}
