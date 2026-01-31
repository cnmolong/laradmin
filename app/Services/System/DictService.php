<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Dict;
use App\Models\System\DictGroup;
use App\Support\Tree;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * 字典服务类
 */
class DictService
{
    /**
     * 获取字典列表
     *
     * @param array $filter 过滤条件
     * @param int $page 页码
     * @param int $pageSize 每页数量
     * @return array|Collection
     */
    public function getDictList(array $filter = [], int $page = 1, int $pageSize = 20)
    {
        $query = Dict::with('group:id,name,title');

        if (isset($filter['title'])) {
            $query->where('title', 'like', '%' . $filter['title'] . '%');
        }
        if (isset($filter['group_name'])) {
            $query->where('group_name', $filter['group_name']);
        }
        if (isset($filter['group_id'])) {
            $query->where('group_id', $filter['group_id']);
        }
        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $query->orderBy('sort', 'asc')->orderBy('id', 'desc');

        if ($page > 0) {
            $total = $query->count();
            $data = $query->skip(($page - 1) * $pageSize)->take($pageSize)->get();

            return [
                'list' => $data,
                'total' => $total,
                'page' => $page,
                'page_size' => $pageSize,
                'total_pages' => ceil($total / $pageSize)
            ];
        }

        return $query->get();
    }

    /**
     * 根据ID获取字典
     *
     * @param int $id
     * @return Dict|null
     */
    public function getDictById(int $id): ?Dict
    {
        return Dict::with('group:id,name,title')->find($id);
    }

    /**
     * 创建字典
     *
     * @param array $data
     * @return Dict
     */
    public function createDict(array $data): Dict
    {
        // 获取分组信息
        if (isset($data['group_id'])) {
            $group = DictGroup::find($data['group_id']);
            if (!$group) {
                throw new \InvalidArgumentException('字典分组不存在');
            }
            $data['group_name'] = $group->name;
        }

        $dict = Dict::create($data);

        // 如果values为空，使用ID作为值
        if (empty($dict->values)) {
            $dict->values = $dict->id;
            $dict->save();
        }

        $this->clearDictCache();
        return $dict;
    }

    /**
     * 更新字典
     *
     * @param int $id
     * @param array $data
     * @return Dict
     */
    public function updateDict(int $id, array $data): Dict
    {
        $dict = Dict::findOrFail($id);

        // 如果修改了分组，更新分组名称
        if (isset($data['group_id']) && $data['group_id'] != $dict->group_id) {
            $group = DictGroup::find($data['group_id']);
            if (!$group) {
                throw new \InvalidArgumentException('字典分组不存在');
            }
            $data['group_name'] = $group->name;
        }

        $dict->fill($data);
        $dict->save();

        $this->clearDictCache();
        return $dict;
    }

    /**
     * 删除字典
     *
     * @param int $id
     * @return bool
     */
    public function deleteDict(int $id): bool
    {
        $dict = Dict::findOrFail($id);
        $dict->delete();

        $this->clearDictCache();
        return true;
    }

    /**
     * 批量删除字典
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteDicts(array $ids): int
    {
        $count = Dict::whereIn('id', $ids)->delete();
        $this->clearDictCache();
        return $count;
    }

    /**
     * 批量更新状态
     *
     * @param array $ids
     * @param int $status
     * @return int
     */
    public function batchUpdateDictStatus(array $ids, int $status): int
    {
        $count = Dict::whereIn('id', $ids)->update(['status' => $status]);
        $this->clearDictCache();
        return $count;
    }

    /**
     * 批量更新排序
     *
     * @param array $data
     * @return bool
     */
    public function batchSortDicts(array $data): bool
    {
        foreach ($data as $item) {
            Dict::where('id', $item['id'])->update(['sort' => $item['sort']]);
        }

        $this->clearDictCache();
        return true;
    }

    /**
     * 根据分组名称获取字典列表
     *
     * @param string $groupName
     * @return Collection
     */
    public function getDictsByGroupName(string $groupName): Collection
    {
        return Dict::where('group_name', $groupName)
            ->where('status', 1)
            ->orderBy('sort', 'asc')
            ->get();
    }

    /**
     * 根据分组ID获取字典列表
     *
     * @param int $groupId
     * @return Collection
     */
    public function getDictsByGroupId(int $groupId): Collection
    {
        return Dict::where('group_id', $groupId)
            ->where('status', 1)
            ->orderBy('sort', 'asc')
            ->get();
    }

    /**
     * 获取字典分组列表
     *
     * @param array $filter 过滤条件
     * @param int $page 页码
     * @param int $pageSize 每页数量
     * @return array|Collection
     */
    public function getGroupList(array $filter = [], int $page = 1, int $pageSize = 20)
    {
        $query = DictGroup::query();

        if (isset($filter['title'])) {
            $query->where('title', 'like', '%' . $filter['title'] . '%');
        }
        if (isset($filter['name'])) {
            $query->where('name', 'like', '%' . $filter['name'] . '%');
        }
        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $query->orderBy('id', 'desc');

        if ($page > 0) {
            $total = $query->count();
            $data = $query->skip(($page - 1) * $pageSize)->take($pageSize)->get();

            return [
                'list' => $data,
                'total' => $total,
                'page' => $page,
                'page_size' => $pageSize,
                'total_pages' => ceil($total / $pageSize)
            ];
        }

        return $query->get();
    }

    /**
     * 获取分组树形结构
     *
     * @return array
     */
    public function getGroupTree(): array
    {
        $groups = DictGroup::orderBy('sort', 'asc')->orderBy('id', 'desc')->get()->toArray();
        $tree = new Tree();
        return $tree->list_to_tree($groups, 0, 'id', 'parent_id');
    }

    /**
     * 根据ID获取分组
     *
     * @param int $id
     * @return DictGroup|null
     */
    public function getGroupById(int $id): ?DictGroup
    {
        return DictGroup::find($id);
    }

    /**
     * 创建分组
     *
     * @param array $data
     * @return DictGroup
     */
    public function createGroup(array $data): DictGroup
    {
        // 验证名称唯一性
        if (DictGroup::where('name', $data['name'])->exists()) {
            throw new \InvalidArgumentException('分组名称已存在');
        }

        // 验证标题唯一性
        if (DictGroup::where('title', $data['title'])->exists()) {
            throw new \InvalidArgumentException('分组标题已存在');
        }

        $data['status'] = $data['status'] ?? 1;
        $group = DictGroup::create($data);

        $this->clearDictCache();
        return $group;
    }

    /**
     * 更新分组
     *
     * @param int $id
     * @param array $data
     * @return DictGroup
     */
    public function updateGroup(int $id, array $data): DictGroup
    {
        $group = DictGroup::findOrFail($id);

        // 验证名称唯一性
        if (isset($data['name']) && $data['name'] != $group->name) {
            if (DictGroup::where('name', $data['name'])->exists()) {
                throw new \InvalidArgumentException('分组名称已存在');
            }
        }

        // 验证标题唯一性
        if (isset($data['title']) && $data['title'] != $group->title) {
            if (DictGroup::where('title', $data['title'])->exists()) {
                throw new \InvalidArgumentException('分组标题已存在');
            }
        }

        $group->fill($data);
        $group->save();

        $this->clearDictCache();
        return $group;
    }

    /**
     * 删除分组
     *
     * @param int $id
     * @return bool
     */
    public function deleteGroup(int $id): bool
    {
        $group = DictGroup::findOrFail($id);

        // 检查是否有子分组
        if (DictGroup::where('parent_id', $id)->exists()) {
            throw new \InvalidArgumentException('该分组下有子分组，无法删除');
        }

        // 检查是否有字典数据
        if (Dict::where('group_id', $id)->exists()) {
            throw new \InvalidArgumentException('该分组下有字典数据，无法删除');
        }

        $group->delete();
        $this->clearDictCache();
        return true;
    }

    /**
     * 批量删除分组
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteGroups(array $ids): int
    {
        $count = 0;
        foreach ($ids as $id) {
            try {
                $this->deleteGroup($id);
                $count++;
            } catch (\Throwable $e) {
                // 跳过无法删除的分组
                continue;
            }
        }
        return $count;
    }

    /**
     * 获取所有字典数据（按分组）
     *
     * @return array
     */
    public function getAllDicts(): array
    {
        $list = Dict::where('status', 1)->get();

        $data = [];
        foreach ($list as $item) {
            $data[$item['group_name']][] = $item;
        }

        return $data;
    }

    /**
     * 根据分组名称获取字典选项（用于下拉框等）
     *
     * @param string $groupName
     * @return array
     */
    public function getDictOptions(string $groupName): array
    {
        $dicts = $this->getDictsByGroupName($groupName);

        return $dicts->map(function ($item) {
            return [
                'label' => $item->title,
                'value' => $item->values,
            ];
        })->toArray();
    }

    /**
     * 搜索字典
     *
     * @param string $keyword
     * @param int $limit
     * @return Collection
     */
    public function searchDicts(string $keyword, int $limit = 10): Collection
    {
        return Dict::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('values', 'like', '%' . $keyword . '%')
            ->where('status', 1)
            ->limit($limit)
            ->get();
    }

    /**
     * 获取字典统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Dict::count();
        $active = Dict::where('status', 1)->count();
        $inactive = Dict::where('status', 0)->count();

        $totalGroups = DictGroup::count();
        $activeGroups = DictGroup::where('status', 1)->count();

        // 按分组统计
        $byGroup = Dict::selectRaw('group_name, COUNT(*) as count')
            ->groupBy('group_name')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        return [
            'dict' => [
                'total' => $total,
                'active' => $active,
                'inactive' => $inactive,
            ],
            'group' => [
                'total' => $totalGroups,
                'active' => $activeGroups,
                'by_count' => $byGroup,
            ],
        ];
    }

    /**
     * 清除字典缓存
     *
     * @return void
     */
    public function clearDictCache(): void
    {
        Cache::forget('dict');
    }

    /**
     * 获取缓存的字典数据
     *
     * @param bool $refresh 是否刷新缓存
     * @return array
     */
    public function getCachedDicts(bool $refresh = false): array
    {
        if ($refresh || !Cache::has('dict')) {
            $data = $this->getAllDicts();
            Cache::put('dict', $data, 3600);
            return $data;
        }

        return Cache::get('dict', []);
    }
}
