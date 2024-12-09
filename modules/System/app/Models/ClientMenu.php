<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class ClientMenu extends \App\Models\BaseModel {

	protected $table = 'system_client_menu';
	protected $with = ['client'];

	protected function casts(): array {
		return [
			'status' => 'integer',
			'sort' => 'integer',
		];
	}
	public function client(){
		return $this->belongsTo(Client::class, 'client_id', 'id');
	}
}
