<?php

namespace App\Domains\ConnectedPlatforms\Controllers;

use App\Domains\Shared\Controller\BaseController;
use Illuminate\Http\Request;

use App\Domains\ConnectedPlatforms\Services\ConnectedPlatformService;
use App\Domains\ConnectedPlatforms\Requests\ConnectedPlatformRequest;

class ConnectedPlatformController extends BaseController
{
    public function __construct(private readonly ConnectedPlatformService $service)
    {
        $this->setACL('connectedplatforms', [
            'list' => ['connectedplatforms.index'],
            'create' => ['connectedplatforms.store'],
            'edit'=> ['connectedplatforms.update'],
            'delete' => ['connectedplatforms.destroy']
        ]);
        parent::__construct();
        $this->setService($this->service);
        $this->setRequest('request', ConnectedPlatformRequest::class);
    }

    // 👉 methods
    public function listarUser(Request $request) {
		$options = $request->all();
		return $this->service->listarUser($options);
	}
}
