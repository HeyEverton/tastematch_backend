<?php

namespace App\Domains\Chat\Services;

use App\Domains\Chat\Models\DirectMessage;
use App\Domains\Shared\Services\BaseService;

class DirectMessageService extends BaseService
{
    public function __construct(private readonly DirectMessage $directMessage)
    {
        $this->setModel($this->directMessage);
    }

    // 👉 methods
    public function listarConversation($options) {
		$data = \App\Domains\Chat\Models\Conversation::query()->paginate($options['per_page'] ?? 15);
		return $data->items();
	}

	public function listarUser($options) {
		$data = \App\Domains\Auth\Models\User::query()->paginate($options['per_page'] ?? 15);
		return $data->items();
	}
}
