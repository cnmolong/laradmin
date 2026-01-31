<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Area;
use App\Support\Tree;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * 地区服务类
 */
class AreaService
{
    /**
     * 获取地区列表
     *
     * @param array $filter 过滤条件
     * @param int $page 页码
     * @param int $pageSize 每页数量
     * @return array|Collection
     */
    public function getAreaList(array $filter = [], int $page = 1, int $pageSize = 20)
    {
        $query = Area::query();

        if (isset($filter['title'])) {
            $query->where('title', 'like', '%' . $filter['title'] . '%');
        }
        if (isset($filter['parent_id'])) {
            $query->where('parent_id', $filter['parent_id']);
        }
        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $query->orderBy('id', 'asc');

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
     * 根据ID获取地区
     *
     * @param int $id
     * @return Area|null
     */
    public function getAreaById(int $id): ?Area
    {
        return Area::find($id);
    }

    /**
     * 获取地区树形结构
     *
     * @param int $parentId 父级ID
     * @return array
     */
    public function getAreaTree(int $parentId = 0): array
    {
        $areas = Area::where('status', 1)
            ->orderBy('id', 'asc')
            ->get()
            ->toArray();

        $tree = new Tree();
        return $tree->list_to_tree($areas, $parentId, 'id', 'parent_id');
    }

    /**
     * 获取子地区列表
     *
     * @param int $parentId
     * @return Collection
     */
    public function getChildren(int $parentId): Collection
    {
        return Area::where('parent_id', $parentId)
            ->where('status', 1)
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * 创建地区
     *
     * @param array $data
     * @return Area
     */
    public function createArea(array $data): Area
    {
        // 验证标题
        if (empty($data['title'])) {
            throw new \InvalidArgumentException('请输入地区名称');
        }

        // 验证父级是否存在
        if (isset($data['parent_id']) && $data['parent_id'] > 0) {
            $parent = Area::find($data['parent_id']);
            if (!$parent) {
                throw new \InvalidArgumentException('父级地区不存在');
            }
        }

        $area = new Area();
        $area->title = $data['title'];
        $area->parent_id = $data['parent_id'] ?? 0;
        $area->status = $data['status'] ?? 1;
        $area->save();

        $this->clearAreaCache();
        return $area;
    }

    /**
     * 更新地区
     *
     * @param int $id
     * @param array $data
     * @return Area
     */
    public function updateArea(int $id, array $data): Area
    {
        $area = Area::findOrFail($id);

        // 验证父级是否存在
        if (isset($data['parent_id']) && $data['parent_id'] > 0) {
            if ($data['parent_id'] == $id) {
                throw new \InvalidArgumentException('不能将父级设置为自己');
            }
            $parent = Area::find($data['parent_id']);
            if (!$parent) {
                throw new \InvalidArgumentException('父级地区不存在');
            }
        }

        // 检查是否将父级设置为自己的子级
        if (isset($data['parent_id'])) {
            if ($this->isDescendant($id, $data['parent_id'])) {
                throw new \InvalidArgumentException('不能将父级设置为自己的子级');
            }
        }

        if (isset($data['title'])) {
            $area->title = $data['title'];
        }
        if (isset($data['parent_id'])) {
            $area->parent_id = $data['parent_id'];
        }
        if (isset($data['status'])) {
            $area->status = $data['status'];
        }

        $area->save();

        $this->clearAreaCache();
        return $area;
    }

    /**
     * 删除地区
     *
     * @param int $id
     * @return bool
     */
    public function deleteArea(int $id): bool
    {
        $area = Area::findOrFail($id);

        // 检查是否有子级
        if (Area::where('parent_id', $id)->exists()) {
            throw new \InvalidArgumentException('该地区下有子地区，无法删除');
        }

        $area->delete();

        $this->clearAreaCache();
        return true;
    }

    /**
     * 批量删除地区
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteAreas(array $ids): int
    {
        $count = 0;
        foreach ($ids as $id) {
            try {
                $this->deleteArea($id);
                $count++;
            } catch (\Throwable $e) {
                // 跳过无法删除的地区
                continue;
            }
        }
        return $count;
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
        if (!in_array($status, [0, 1])) {
            throw new \InvalidArgumentException('状态必须是0或1');
        }

        $count = Area::whereIn('id', $ids)->update(['status' => $status]);
        $this->clearAreaCache();
        return $count;
    }

    /**
     * 搜索地区
     *
     * @param string $keyword
     * @param int $limit
     * @return Collection
     */
    public function searchAreas(string $keyword, int $limit = 10): Collection
    {
        return Area::where('title', 'like', '%' . $keyword . '%')
            ->where('status', 1)
            ->limit($limit)
            ->get();
    }

    /**
     * 获取所有省份（顶级地区）
     *
     * @return Collection
     */
    public function getProvinces(): Collection
    {
        return Area::where('parent_id', 0)
            ->where('status', 1)
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * 获取地区统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Area::count();
        $active = Area::where('status', 1)->count();
        $inactive = Area::where('status', 0)->count();
        $provinces = Area::where('parent_id', 0)->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'provinces' => $provinces,
        ];
    }

    /**
     * 检查是否为后代节点
     *
     * @param int $ancestorId 祖先节点ID
     * @param int $descendantId 后代节点ID
     * @return bool
     */
    public function isDescendant(int $ancestorId, int $descendantId): bool
    {
        if ($ancestorId === $descendantId) {
            return false;
        }

        $current = Area::find($descendantId);
        while ($current && $current->parent_id > 0) {
            if ($current->parent_id === $ancestorId) {
                return true;
            }
            $current = Area::find($current->parent_id);
        }

        return false;
    }

    /**
     * 获取地区完整路径
     *
     * @param int $id
     * @return array
     */
    public function getAreaPath(int $id): array
    {
        $path = [];
        $area = Area::find($id);

        while ($area) {
            array_unshift($path, $area);
            if ($area->parent_id > 0) {
                $area = Area::find($area->parent_id);
            } else {
                $area = null;
            }
        }

        return $path;
    }

    /**
     * 清除地区缓存
     *
     * @return void
     */
    public function clearAreaCache(): void
    {
        Cache::forget('area_tree');
        Cache::forget('area_list');
    }

    /**
     * 获取缓存的地区树
     *
     * @param bool $refresh 是否刷新缓存
     * @return array
     */
    public function getCachedAreaTree(bool $refresh = false): array
    {
        $cacheKey = 'area_tree';

        if ($refresh || !Cache::has($cacheKey)) {
            $tree = $this->getAreaTree();
            Cache::put($cacheKey, $tree, 3600);
            return $tree;
        }

        return Cache::get($cacheKey, []);
    }

    /**
     * 获取缓存的地区列表
     *
     * @param bool $refresh 是否刷新缓存
     * @return Collection
     */
    public function getCachedAreaList(bool $refresh = false): Collection
    {
        $cacheKey = 'area_list';

        if ($refresh || !Cache::has($cacheKey)) {
            $list = Area::where('status', 1)->orderBy('id', 'asc')->get();
            Cache::put($cacheKey, $list, 3600);
            return $list;
        }

        return Cache::get($cacheKey, collect());
    }
}
