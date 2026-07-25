<?php

namespace App\Domains\Explore\Services;

use App\Domains\Explore\Models\UserCurrentlyPlaying;
use App\Domains\Shared\Services\BaseService;

class UserCurrentlyPlayingService extends BaseService
{
    public function __construct(private readonly UserCurrentlyPlaying $userCurrentlyPlaying)
    {
        $this->setModel($this->userCurrentlyPlaying);
    }

    // 👉 methods
    public function listarUser($options) {
		$data = \App\Domains\Auth\Models\User::query()->paginate($options['per_page'] ?? 15);
		return $data->items();
	}
}
