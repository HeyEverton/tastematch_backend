<?php

namespace App\Domains\ConnectedPlatforms\Services;

use App\Domains\ConnectedPlatforms\Models\ConnectedPlatform;
use App\Domains\Shared\Services\BaseService;

class ConnectedPlatformService extends BaseService
{
    public function __construct(private readonly ConnectedPlatform $connectedPlatform)
    {
        $this->setModel($this->connectedPlatform);
    }

    // 👉 methods
    public function listarUser($options) {
		$data = \App\Domains\Auth\Models\User::query()->paginate($options['per_page'] ?? 15);
		return $data->items();
	}
}
