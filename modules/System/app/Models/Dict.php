<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\System\Models;

class Dict extends \App\Models\BaseModel {

	protected $table = 'system_dicts';
	protected $fillable = ['title', 'values', 'group_id', 'sort', 'status'];
	protected $hidden = ['deleted_at'];
}
