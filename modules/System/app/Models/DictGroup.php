<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\System\Models;

class DictGroup extends \App\Models\BaseModel {

	protected $table = 'system_dict_groups';
	protected $fillable = ['title', 'name', 'parent_id', 'sort', 'status'];
	protected $hidden = ['deleted_at'];

	protected function casts(): array {
		return [
			'parent_id' => 'integer',
			'status' => 'integer',
			'sort' => 'integer',
		];
	}

}
