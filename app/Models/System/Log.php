<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Models\System;

use App\Models\Auth\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 系统日志模型
 */
class Log extends \App\Models\BaseModel
{
    use HasFactory;

    protected $table = 'system_logs';
    protected $fillable = [
        'title',
        'name',
        'url',
        'method',
        'client_ip',
        'browser',
        'user_id',
        'data',
        'remark',
        'status',
        'user_agent',
        'response_time'
    ];
    protected $hidden = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'data' => 'json',
            'response_time' => 'float',
            'status' => 'integer',
        ];
    }

    /**
     * 关联用户
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'user_id', 'uid');
    }

    /**
     * 状态文本属性
     */
    protected function statusText(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => match($attributes['status']) {
                1 => '成功',
                0 => '失败',
                default => '未知'
            },
        );
    }

    /**
     * 请求方法文本属性
     */
    protected function methodText(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => strtoupper($value),
        );
    }
}
