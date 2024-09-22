<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\Member\Models;

use App\Models\BaseModel;

class MemberLevel extends BaseModel {

	protected $table = 'member_level';
	protected $fillable = ['title', 'name', 'icon', 'sort', 'status', 'remark', 'created_at', 'updated_at'];
	// protected $hidden = ['deleted_at'];

	public function members(){
		return $this->belongsToMany(Member::class, 'member_has_level', 'level_id', 'member_id');
	}
}
