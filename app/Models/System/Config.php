<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Models\System;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Cache;

/**
 * 系统配置模型
 */
class Config extends \App\Models\BaseModel
{
    use HasFactory;

    protected $table = 'system_configs';
    protected $fillable = [
        'values',
        'name',
        'title',
        'group',
        'remark',
        'type',
        'status',
        'sort',
        'option'
    ];
    protected $hidden = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'option' => 'json',
            'values' => 'json',
            'sort' => 'integer',
            'status' => 'integer',
        ];
    }

    /**
     * 选项属性
     */
    protected function options(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $data) => [
                'placeholder' => $data['title'],
                'options' => $data['option'] ?? [],
            ],
        );
    }

    /**
     * 标签属性
     */
    protected function label(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $data) => $data['title'],
        );
    }

    /**
     * 属性名称
     */
    protected function prop(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $data) => $data['name'],
        );
    }

}
