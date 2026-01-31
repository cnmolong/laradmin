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

/**
 * 系统定时任务模型
 *
 * 定时任务类型: command(命令), url(请求URL), job(队列任务)
 * 任务状态: 0(禁用), 1(启用)
 */
class Crontab extends \App\Models\BaseModel {

	protected $table = 'system_crontabs';
	protected $fillable = [];
	protected $hidden = ['deleted_at'];

	protected function casts(): array {
		return [
			'status' => 'integer',
		];
	}

	/**
	 * 检查任务是否启用
	 */
	public function isEnabled(): bool {
		return $this->status === 1;
	}

	/**
	 * 检查任务是否禁用
	 */
	public function isDisabled(): bool {
		return $this->status === 0;
	}

	/**
	 * 检查是否为命令类型任务
	 */
	public function isCommand(): bool {
		return $this->type === 'command';
	}

	/**
	 * 检查是否为URL请求类型任务
	 */
	public function isUrl(): bool {
		return $this->type === 'url';
	}

	/**
	 * 检查是否为队列任务类型
	 */
	public function isJob(): bool {
		return $this->type === 'job';
	}
}
