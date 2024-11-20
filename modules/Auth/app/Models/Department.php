<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\Auth\Models;

class Department extends \App\Models\BaseModel {

	protected $table = 'auth_departments';
	protected $fillable = ['title', 'name', 'parent_id', 'status', 'sort'];
	protected $hidden = ['deleted_at'];

	protected function casts(): array {
		return [
			'parent_id' => 'integer',
			'sort' => 'integer',
		];
	}

	public function members(){
		return $this->hasMany(Admin::class, 'department_id', 'uid');
	}
}
