<?php

namespace App\Domains\Connections\Controllers;

use App\Domains\Shared\Controller\BaseController;
use Illuminate\Http\Request;

use App\Domains\Connections\Services\FriendshipService;
use App\Domains\Connections\Requests\FriendshipRequest;

class FriendshipController extends BaseController
{
    public function __construct(private readonly FriendshipService $service)
    {
        $this->setACL('connections', [
            'list' => ['connections.index'],
            'create' => ['connections.store'],
            'edit'=> ['connections.update'],
            'delete' => ['connections.destroy']
        ]);
        parent::__construct();
        $this->setService($this->service);
        $this->setRequest('request', FriendshipRequest::class);
    }

    // 👉 methods
    public function listarUser(Request $request) {
		$options = $request->all();
		return $this->service->listarUser($options);
	}
}
