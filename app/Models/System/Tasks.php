<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Models\System;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use App\Models\Auth\Admin;

/**
 * 系统任务模型
 *
 * 任务类型: import(导入), export(导出)
 * 任务状态: 0(处理中), 1(已完成), 2(失败)
 */
class Tasks extends \App\Models\BaseModel {

	protected $table = 'system_tasks';
	protected $fillable = [];
	protected $hidden = ['deleted_at'];
	protected $appends = ['url'];

	protected function casts(): array {
		return [
			'status' => 'integer',
			'user_id' => 'integer',
		];
	}

	/**
	 * 检查任务是否正在处理中
	 */
	public function isProcessing(Tasks $task): bool {
		return $task->status === 0;
	}

	/**
	 * 检查任务是否已完成
	 */
	public function isCompleted(Tasks $task): bool {
		return $task->status === 1;
	}

	/**
	 * 检查任务是否失败
	 */
	public function isFailed(Tasks $task): bool {
		return $task->status === 2;
	}

	/**
	 * 检查是否为导出任务
	 */
	public function isExport(Tasks $task): bool {
		return $task->type === 'export';
	}

	/**
	 * 检查是否为导入任务
	 */
	public function isImport(Tasks $task): bool {
		return $task->type === 'import';
	}

	/**
	 * 获取任务文件访问URL
	 */
	public function url(): Attribute {
		return Attribute::make(
			get: fn (?string $value, array $attributes) =>
				!empty($attributes['file']) ? Storage::disk('public')->url($attributes['file']) : null,
		);
	}

	/**
	 * 任务所属用户关联
	 */
	public function user() {
		return $this->belongsTo(Admin::class, 'user_id', 'uid');
	}
}
