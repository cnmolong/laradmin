<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Config;
use Illuminate\Support\Facades\Cache;

/**
 * 设置服务类（兼容旧代码，内部使用ConfigService）
 */
class SettingService
{
    private ConfigService $configService;

    public function __construct(ConfigService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * 获取配置列表
     *
     * @param mixed $request
     * @return mixed
     */
    public function getDataList($request)
    {
        $filter = [];
        if ($request->filled('group_name')) {
            $filter['group'] = $request->input('group_name');
        }

        $configs = $this->configService->getConfigList($filter);

        return $configs->pluck('values', 'name');
    }

    /**
     * 创建配置
     *
     * @param mixed $request
     * @return Config
     */
    public function create($request)
    {
        $data = $request->all();
        return $this->configService->createConfig($data);
    }

    /**
     * 更新配置
     *
     * @param mixed $request
     * @return Config
     */
    public function update($request)
    {
        $id = $request->input('id');
        $data = $request->only(['title', 'name', 'values', 'type', 'group', 'remark', 'sort', 'option']);

        return $this->configService->updateConfig($id, $data);
    }

    /**
     * 保存设置
     *
     * @param mixed $request
     * @return bool
     */
    public function saveSetting($request)
    {
        $data = $request->all();
        return $this->configService->setValues($data);
    }

    /**
     * 删除配置
     *
     * @param mixed $request
     * @return bool
     */
    public function delete($request)
    {
        $id = $request->input('id');
        return $this->configService->deleteConfig($id);
    }

    /**
     * 获取字段（用于表单）
     *
     * @param mixed $request
     * @return mixed
     */
    public function getFields($request)
    {
        $filter = [];
        if ($request->filled('group_name')) {
            $filter['group'] = $request->input('group_name');
        }

        return $this->configService->getConfigFields($filter['group'] ?? null);
    }

    /**
     * 设置配置缓存
     *
     * @param bool $refresh 是否刷新
     * @return void
     */
    public static function setConfigCache(bool $refresh = false): void
    {
        $cacheKey = 'config';

        if ($refresh || !Cache::has($cacheKey)) {
            $config = Config::orderBy('sort', 'asc')->pluck('values', 'name');
            Cache::put($cacheKey, $config, 3600);
        }
    }

    /**
     * 获取配置缓存
     *
     * @param bool $refresh 是否刷新
     * @return mixed
     */
    public static function getConfigCache(bool $refresh = false)
    {
        return self::setConfigCache($refresh);
    }
}
