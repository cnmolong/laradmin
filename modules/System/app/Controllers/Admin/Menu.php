<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\System\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Traits\AdminController;
use Modules\System\Services\ClientMenuService;

class Menu extends BaseController {

	use AdminController;
	protected $service = null;

	public function __construct(ClientMenuService $service) {
		$this->service = $service;
	}
}
