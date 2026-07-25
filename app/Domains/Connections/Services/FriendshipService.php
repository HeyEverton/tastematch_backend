<?php

namespace App\Domains\Connections\Services;

use App\Domains\Connections\Models\Friendship;
use App\Domains\Shared\Services\BaseService;

class FriendshipService extends BaseService
{
    public function __construct(private readonly Friendship $friendship)
    {
        $this->setModel($this->friendship);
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
