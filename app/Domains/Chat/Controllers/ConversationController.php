<?php

namespace App\Domains\Chat\Controllers;

use App\Domains\Shared\Controller\BaseController;
use Illuminate\Http\Request;

use App\Domains\Chat\Services\ConversationService;
use App\Domains\Chat\Requests\ConversationRequest;

class ConversationController extends BaseController
{
    public function __construct(private readonly ConversationService $service)
    {
        $this->setACL('chat', [
            'list' => ['chat.index'],
            'create' => ['chat.store'],
            'edit'=> ['chat.update'],
            'delete' => ['chat.destroy']
        ]);
        parent::__construct();
        $this->setService($this->service);
        $this->setRequest('request', ConversationRequest::class);
    }

    // 👉 methods
    public function listarUser(Request $request) {
		$options = $request->all();
		return $this->service->listarUser($options);
	}
}
