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
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * 系统配置服务类
 */
class ConfigService
{
    /**
     * 获取配置列表
     *
     * @param array $filter 过滤条件
     * @param int $limit 限制数量
     * @return Collection
     */
    public function getConfigList(array $filter = [], int $limit = 0): Collection
    {
        $query = Config::query();

        if (isset($filter['group'])) {
            $query->where('group', $filter['group']);
        }

        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        if (isset($filter['keyword'])) {
            $query->where(function ($q) use ($filter) {
                $q->where('title', 'like', '%' . $filter['keyword'] . '%')
                  ->orWhere('name', 'like', '%' . $filter['keyword'] . '%');
            });
        }

        $query->orderBy('sort', 'asc');

        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * 根据ID获取配置
     *
     * @param int $id
     * @return Config|null
     */
    public function getConfigById(int $id): ?Config
    {
        return Config::find($id);
    }

    /**
     * 根据名称获取配置
     *
     * @param string $name
     * @return Config|null
     */
    public function getConfigByName(string $name): ?Config
    {
        return Config::where('name', $name)->first();
    }

    /**
     * 创建配置
     *
     * @param array $data
     * @return Config
     */
    public function createConfig(array $data): Config
    {
        // 验证配置名称是否唯一
        if (!$this->isNameUnique($data['name'])) {
            throw new \InvalidArgumentException('配置名称已存在');
        }

        $config = Config::create($data);
        $this->clearConfigCache($config->group);
        return $config;
    }

    /**
     * 更新配置
     *
     * @param int $id
     * @param array $data
     * @return Config
     */
    public function updateConfig(int $id, array $data): Config
    {
        $config = Config::findOrFail($id);

        // 如果修改了名称，验证是否唯一
        if (isset($data['name']) && $data['name'] !== $config->name) {
            if (!$this->isNameUnique($data['name'], $id)) {
                throw new \InvalidArgumentException('配置名称已存在');
            }
        }

        $config->fill($data);
        $config->save();

        $this->clearConfigCache($config->group);
        return $config;
    }

    /**
     * 删除配置
     *
     * @param int $id
     * @return bool
     */
    public function deleteConfig(int $id): bool
    {
        $config = Config::findOrFail($id);
        $group = $config->group;

        $config->delete();
        $this->clearConfigCache($group);
        return true;
    }

    /**
     * 批量删除配置
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteConfigs(array $ids): int
    {
        $configs = Config::whereIn('id', $ids)->get();
        $groups = $configs->pluck('group')->unique()->toArray();

        $count = Config::whereIn('id', $ids)->delete();

        foreach ($groups as $group) {
            $this->clearConfigCache($group);
        }

        return $count;
    }

    /**
     * 根据配置组获取配置
     *
     * @param string $group
     * @return array
     */
    public function getConfigsByGroup(string $group): array
    {
        $cacheKey = 'system_configs_' . $group;

        return Cache::remember($cacheKey, 3600, function () use ($group) {
            return Config::where('group', $group)
                ->where('status', 1)
                ->orderBy('sort', 'asc')
                ->get()
                ->keyBy('name')
                ->toArray();
        });
    }

    /**
     * 根据名称获取配置值
     *
     * @param string $name
     * @param mixed $default
     * @return mixed
     */
    public function getValue(string $name, $default = null)
    {
        $cacheKey = 'system_config_value_' . $name;

        return Cache::remember($cacheKey, 3600, function () use ($name, $default) {
            $config = Config::where('name', $name)
                ->where('status', 1)
                ->first();

            return $config ? $config->values : $default;
        });
    }

    /**
     * 批量获取配置值
     *
     * @param array $names
     * @return array
     */
    public function getValues(array $names): array
    {
        $configs = Config::whereIn('name', $names)
            ->where('status', 1)
            ->get()
            ->pluck('values', 'name');

        $result = [];
        foreach ($names as $name) {
            $result[$name] = $configs->get($name, null);
        }

        return $result;
    }

    /**
     * 设置配置值
     *
     * @param string $name
     * @param mixed $value
     * @return bool
     */
    public function setValue(string $name, $value): bool
    {
        $config = Config::where('name', $name)->first();

        if ($config) {
            $config->values = $value;
            $config->save();

            Cache::forget('system_config_value_' . $name);
            Cache::forget('system_configs_' . $config->group);

            return true;
        }

        return false;
    }

    /**
     * 批量设置配置值
     *
     * @param array $data
     * @return bool
     */
    public function setValues(array $data): bool
    {
        foreach ($data as $name => $value) {
            $this->setValue($name, $value);
        }

        return true;
    }

    /**
     * 清除配置缓存
     *
     * @param string|null $group
     * @return void
     */
    public function clearConfigCache(?string $group = null): void
    {
        if ($group) {
            Cache::forget('system_configs_' . $group);
        } else {
            // 清除所有配置缓存
            $groups = array_keys($this->getGroupList());
            foreach ($groups as $g) {
                Cache::forget('system_configs_' . $g);
            }
        }

        // 清除所有配置值缓存
        $configs = Config::all();
        foreach ($configs as $config) {
            Cache::forget('system_config_value_' . $config->name);
        }
    }

    /**
     * 检查配置名称是否唯一
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function isNameUnique(string $name, ?int $excludeId = null): bool
    {
        $query = Config::where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 获取配置树形结构
     *
     * @return array
     */
    public function getConfigTree(): array
    {
        $groups = $this->getGroupList();
        $result = [];

        foreach ($groups as $key => $title) {
            $configs = Config::where('group', $key)
                ->where('status', 1)
                ->orderBy('sort', 'asc')
                ->get();

            $result[] = [
                'group' => $key,
                'title' => $title,
                'configs' => $configs
            ];
        }

        return $result;
    }

    /**
     * 导出配置
     *
     * @param string|null $group
     * @return array
     */
    public function exportConfigs(?string $group = null): array
    {
        $query = Config::where('status', 1);

        if ($group) {
            $query->where('group', $group);
        }

        return $query->orderBy('sort', 'asc')->get()->toArray();
    }

    /**
     * 导入配置
     *
     * @param array $configs
     * @return array
     */
    public function importConfigs(array $configs): array
    {
        $successCount = 0;
        $failCount = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($configs as $index => $configData) {
                try {
                    $existing = Config::where('name', $configData['name'])->first();

                    if ($existing) {
                        // 更新现有配置
                        $existing->fill($configData);
                        $existing->save();
                    } else {
                        // 创建新配置
                        Config::create($configData);
                    }

                    $successCount++;
                } catch (\Throwable $e) {
                    $failCount++;
                    $errors[] = [
                        'row' => $index + 1,
                        'name' => $configData['name'] ?? '',
                        'error' => $e->getMessage()
                    ];
                }
            }

            DB::commit();
            $this->clearConfigCache();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return [
            'success_count' => $successCount,
            'fail_count' => $failCount,
            'errors' => $errors
        ];
    }

    /**
     * 获取配置统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Config::count();
        $active = Config::where('status', 1)->count();
        $inactive = Config::where('status', 0)->count();

        // 按组统计
        $byGroup = [];
        $groups = $this->getGroupList();
        foreach ($groups as $key => $title) {
            $count = Config::where('group', $key)->count();
            $byGroup[] = [
                'group' => $key,
                'title' => $title,
                'count' => $count
            ];
        }

        // 按类型统计
        $byType = [];
        $types = $this->getTypeList();
        foreach ($types as $key => $title) {
            $count = Config::where('type', $key)->count();
            $byType[] = [
                'type' => $key,
                'title' => $title,
                'count' => $count
            ];
        }

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'by_group' => $byGroup,
            'by_type' => $byType,
        ];
    }

    /**
     * 搜索配置
     *
     * @param string $keyword
     * @param int $limit
     * @return Collection
     */
    public function searchConfigs(string $keyword, int $limit = 10): Collection
    {
        return Config::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('name', 'like', '%' . $keyword . '%')
            ->where('status', 1)
            ->limit($limit)
            ->get(['id', 'name', 'title', 'group', 'type']);
    }

    /**
     * 批量更新排序
     *
     * @param array $data
     * @return bool
     */
    public function batchSort(array $data): bool
    {
        foreach ($data as $item) {
            Config::where('id', $item['id'])->update(['sort' => $item['sort']]);
        }

        return true;
    }

    /**
     * 批量更新状态
     *
     * @param array $ids
     * @param int $status
     * @return int
     */
    public function batchUpdateStatus(array $ids, int $status): int
    {
        $count = Config::whereIn('id', $ids)->update(['status' => $status]);

        $configs = Config::whereIn('id', $ids)->get();
        $groups = $configs->pluck('group')->unique()->toArray();

        foreach ($groups as $group) {
            Cache::forget('system_configs_' . $group);
        }

        return $count;
    }

    /**
     * 获取配置字段（用于表单）
     *
     * @param string|null $group
     * @return Collection
     */
    public function getConfigFields(?string $group = null): Collection
    {
        $query = Config::query();

        if ($group) {
            $query->where('group', $group);
        }

        return $query->orderBy('sort', 'asc')->get()->append(['options', 'label']);
    }

    /**
     * 获取配置组列表
     *
     * @return array
     */
    public function getGroupList(): array
    {
        return [
            'base' => '基础设置',
            'upload' => '上传设置',
            'email' => '邮件设置',
            'sms' => '短信设置',
            'wechat' => '微信设置',
            'other' => '其他设置',
        ];
    }

    /**
     * 获取配置类型列表
     *
     * @return array
     */
    public function getTypeList(): array
    {
        return [
            'text' => '文本',
            'textarea' => '文本域',
            'number' => '数字',
            'select' => '下拉框',
            'radio' => '单选框',
            'checkbox' => '复选框',
            'switch' => '开关',
            'date' => '日期',
            'datetime' => '日期时间',
            'image' => '图片',
            'file' => '文件',
            'json' => 'JSON',
            'editor' => '富文本编辑器',
        ];
    }
}
