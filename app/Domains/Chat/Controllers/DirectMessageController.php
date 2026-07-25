<?php

namespace App\Domains\Chat\Controllers;

use App\Domains\Shared\Controller\BaseController;
use Illuminate\Http\Request;

use App\Domains\Chat\Services\DirectMessageService;
use App\Domains\Chat\Requests\DirectMessageRequest;

class DirectMessageController extends BaseController
{
    public function __construct(private readonly DirectMessageService $service)
    {
        $this->setACL('chat', [
            'list' => ['chat.index'],
            'create' => ['chat.store'],
            'edit'=> ['chat.update'],
            'delete' => ['chat.destroy']
        ]);
        parent::__construct();
        $this->setService($this->service);
        $this->setRequest('request', DirectMessageRequest::class);
    }

    // 👉 methods
    public function listarConversation(Request $request) {
		$options = $request->all();
		return $this->service->listarConversation($options);
	}

	public function listarUser(Request $request) {
		$options = $request->all();
		return $this->service->listarUser($options);
	}
}
