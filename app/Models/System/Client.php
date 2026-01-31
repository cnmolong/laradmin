<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Models\System;

/**
 * 客户端模型
 */
class Client extends \App\Models\BaseModel
{
    protected $table = 'system_client';
    protected $fillable = ['title', 'app_id', 'secret', 'redirect', 'status'];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }
}
