<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\Ads\Models;

use App\Models\BaseModel;

class Ads extends BaseModel {

	protected $table = 'operate_ads';
	protected $fillable = ['title', 'description', 'logo', 'sort','status'];
	// protected $hidden = ['deleted_at'];

	protected function casts(): array {
		return [
			'sort' => 'integer',
			'status' => 'integer',
			'created_at' => 'datetime:Y-m-d H:i:s',
			'updated_at' => 'datetime:Y-m-d H:i:s',
		];
	}
}
