<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\Auth;

use App\Models\Auth\Permission;
use App\Models\Auth\Admin;
use App\Support\Tree;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 菜单/权限服务类
 */
class MenuService
{
    /**
     * 获取权限节点列表
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function getDataList($request): array
    {
        $map = [];

        if ($request->filled('title')) {
            $map[] = ['title', 'like', '%' . $request->input('title') . '%'];
        }
        if ($request->filled('name')) {
            $map[] = ['name', 'like', '%' . $request->input('name') . '%'];
        }
        if ($request->filled('pid')) {
            $map[] = ['parent_id', '=', $request->input('pid')];
        }
        if ($request->filled('type')) {
            $map[] = ['type', '=', $request->input('type')];
        }
        if ($request->filled('status')) {
            $map[] = ['status', '=', $request->input('status')];
        }

        $query = Permission::where($map)
            ->orderBy('sort', 'asc')
            ->orderBy('id', 'desc');

        // 是否返回树形结构
        if ($request->input('is_tree', 0) == 1) {
            $tree = new Tree();
            return $tree->list_to_tree(
                $query->get()->append(['meta'])->toArray(),
                0,
                'id',
                'parent_id'
            );
        }

        // 分页返回
        $limit = $request->input('limit', 10);
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $limit;

        return [
            'total' => $query->count(),
            'page' => $page,
            'limit' => $limit,
            'data' => $query->offset($offset)->limit($limit)->get()->append(['meta'])
        ];
    }

    /**
     * 获取当前用户的权限节点
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function getMyMenuList($request): array
    {
        $uid = auth('admin')->id();
        $tree = new Tree();
        $menu = [];
        $permissions = [];

        // 超级管理员获取所有权限
        if ($uid == env('ADMIN_ID', 1)) {
            $query = Permission::orderBy('sort', 'asc');

            $menu = $tree->list_to_tree(
                $query->where('type', '<>', 'button')
                    ->where('status', 1)
                    ->get()
                    ->append(['meta'])
                    ->toArray(),
                0,
                'id',
                'parent_id'
            );

            $permissions = Permission::where('status', 1)
                ->pluck('name')
                ->toArray();
        } else {
            // 普通用户获取角色权限
            $admin = Admin::with(['roles.permissions'])->findOrFail($uid);

            $permissionIds = [];
            $permissionNames = [];

            foreach ($admin->roles as $role) {
                foreach ($role->permissions as $permission) {
                    $permissionIds[$permission->id] = $permission;
                    $permissionNames[] = $permission->name;
                }
            }

            $menu = $tree->list_to_tree(
                array_values(array_filter(
                    array_map(function ($p) {
                        return $p->type != 'button' && $p->status == 1 ? $p->append(['meta'])->toArray() : null;
                    }, $permissionIds)
                )),
                0,
                'id',
                'parent_id'
            );

            $permissions = array_unique($permissionNames);
        }

        return [
            'menu' => $menu,
            'permissions' => $permissions
        ];
    }

    /**
     * 创建权限节点
     *
     * @param \Illuminate\Http\Request $request
     * @return Permission
     * @throws \Exception
     */
    public function create($request): Permission
    {
        $request->validate([
            'title' => 'required|unique:auth_permissions,title',
            'name' => 'required|unique:auth_permissions,name',
            'type' => 'required|in:menu,button,link',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['status'] = $data['status'] ?? 1;
            $data['sort'] = $data['sort'] ?? 0;
            $data['parent_id'] = $data['parent_id'] ?? 0;

            $permission = Permission::create($data);

            DB::commit();

            Log::info('创建权限节点成功', ['id' => $permission->id, 'name' => $permission->name]);

            return $permission;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('创建权限节点失败', ['error' => $e->getMessage()]);
            throw new \Exception('创建权限节点失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新权限节点
     *
     * @param \Illuminate\Http\Request $request
     * @return Permission
     * @throws \Exception
     */
    public function update($request): Permission
    {
        try {
            $permission = Permission::findOrFail($request->input('id'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('权限节点不存在');
        }

        try {
            DB::beginTransaction();

            // 允许更新的字段
            $fillable = [
                'title', 'name', 'parent_id', 'path', 'component', 'redirect',
                'type', 'hidden_breadcrumb', 'hidden', 'affix', 'color',
                'fullpage', 'icon', 'status', 'sort'
            ];

            foreach ($fillable as $field) {
                if ($request->filled($field)) {
                    $permission->{$field} = $request->input($field);
                }
            }

            // 防止循环引用
            if ($request->filled('parent_id') && $request->input('parent_id') == $permission->id) {
                throw new \Exception('不能将权限节点设置为自己的子节点');
            }

            $permission->save();

            DB::commit();

            Log::info('更新权限节点成功', ['id' => $permission->id, 'name' => $permission->name]);

            return $permission;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('更新权限节点失败', ['id' => $request->input('id'), 'error' => $e->getMessage()]);
            throw new \Exception('更新权限节点失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除权限节点
     *
     * @param \Illuminate\Http\Request $request
     * @return bool
     * @throws \Exception
     */
    public function delete($request): bool
    {
        if ($request->filled('id')) {
            try {
                $permission = Permission::findOrFail($request->input('id'));

                // 检查是否有子节点
                if ($permission->children()->exists()) {
                    throw new \Exception('该权限节点下有子节点，无法删除');
                }

                $permission->roles()->detach();
                $permission->delete();

                Log::info('删除权限节点成功', ['id' => $permission->id, 'name' => $permission->name]);

                return true;
            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                throw new \Exception('权限节点不存在');
            }
        }

        if ($request->filled('ids')) {
            try {
                $permissions = Permission::whereIn('id', $request->input('ids'))->get();

                foreach ($permissions as $permission) {
                    // 检查是否有子节点
                    if ($permission->children()->exists()) {
                        throw new \Exception("权限节点「{$permission->title}」下有子节点，无法删除");
                    }

                    $permission->roles()->detach();
                    $permission->delete();

                    Log::info('删除权限节点成功', ['id' => $permission->id, 'name' => $permission->name]);
                }

                return true;
            } catch (\Throwable $e) {
                Log::error('批量删除权限节点失败', ['ids' => $request->input('ids'), 'error' => $e->getMessage()]);
                throw new \Exception('批量删除权限节点失败: ' . $e->getMessage());
            }
        }

        throw new \Exception('参数错误');
    }

    /**
     * 批量导入菜单
     *
     * @param array $data
     * @param int $parent_id
     * @return void
     */
    public function importMenu(array $data, int $parent_id = 0): void
    {
        try {
            foreach ($data as $key => $value) {
                $save = [
                    'title' => $value['title'],
                    'name' => $value['name'],
                    'path' => $value['path'] ?? '',
                    'component' => $value['component'] ?? '',
                    'type' => $value['type'] ?? 'menu',
                    'affix' => $value['affix'] ?? 0,
                    'hidden' => $value['hidden'] ?? 0,
                    'parent_id' => $parent_id,
                    'status' => 1,
                    'sort' => $value['sort'] ?? $key,
                    'icon' => $value['icon'] ?? '',
                    'redirect' => $value['redirect'] ?? '',
                    'hidden_breadcrumb' => $value['hidden_breadcrumb'] ?? 0,
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                ];

                $id = Permission::insertGetId($save);

                Log::info('导入菜单节点成功', ['id' => $id, 'name' => $value['name']]);

                if (isset($value['children']) && !empty($value['children'])) {
                    $this->importMenu($value['children'], $id);
                }
            }
        } catch (\Throwable $e) {
            Log::error('导入菜单失败', ['error' => $e->getMessage()]);
            throw new \Exception('导入菜单失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取权限节点详情
     *
     * @param int $id
     * @return Permission
     * @throws \Exception
     */
    public function getDetail(int $id): Permission
    {
        try {
            return Permission::with(['parent', 'children', 'roles'])->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('权限节点不存在');
        }
    }

    /**
     * 获取树形结构的菜单
     *
     * @param array $where
     * @return array
     */
    public function getTree(array $where = []): array
    {
        return Permission::getTree($where);
    }

    /**
     * 移动权限节点
     *
     * @param int $id
     * @param int $newParentId
     * @return bool
     * @throws \Exception
     */
    public function move(int $id, int $newParentId): bool
    {
        try {
            $permission = Permission::findOrFail($id);

            // 防止循环引用
            if ($newParentId == $id) {
                throw new \Exception('不能将权限节点移动到自身下');
            }

            if ($newParentId > 0) {
                $newParent = Permission::findOrFail($newParentId);

                // 检查新父级是否是当前节点的子孙
                $descendantIds = $this->getAllDescendantIds($id);
                if (in_array($newParentId, $descendantIds)) {
                    throw new \Exception('不能将权限节点移动到其子孙节点下');
                }
            }

            $permission->parent_id = $newParentId;
            $permission->save();

            Log::info('移动权限节点成功', ['id' => $id, 'new_parent_id' => $newParentId]);

            return true;
        } catch (\Throwable $e) {
            Log::error('移动权限节点失败', ['id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('移动权限节点失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取所有子孙节点ID
     *
     * @param int $id
     * @return array
     */
    public function getAllDescendantIds(int $id): array
    {
        $ids = [];
        $permission = Permission::findOrFail($id);
        $children = $permission->children;

        foreach ($children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->getAllDescendantIds($child->id));
        }

        return $ids;
    }

    /**
     * 复制权限节点
     *
     * @param int $id
     * @param int|null $newParentId
     * @return Permission
     * @throws \Exception
     */
    public function copy(int $id, ?int $newParentId = null): Permission
    {
        try {
            $originalPermission = Permission::with('children')->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('权限节点不存在');
        }

        try {
            DB::beginTransaction();

            $newPermission = $originalPermission->copy($newParentId ?? $originalPermission->parent_id);

            DB::commit();

            Log::info('复制权限节点成功', [
                'original_id' => $originalPermission->id,
                'new_id' => $newPermission->id
            ]);

            return $newPermission;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('复制权限节点失败', ['id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('复制权限节点失败: ' . $e->getMessage());
        }
    }

    /**
     * 批量更新权限节点状态
     *
     * @param array $ids
     * @param int $status
     * @return int
     */
    public function batchUpdateStatus(array $ids, int $status): int
    {
        return Permission::whereIn('id', $ids)->update(['status' => $status]);
    }

    /**
     * 搜索权限节点
     *
     * @param string $keyword
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchPermissions(string $keyword, int $limit = 10)
    {
        return Permission::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('name', 'like', '%' . $keyword . '%')
            ->limit($limit)
            ->get(['id', 'title', 'name', 'type', 'path']);
    }

    /**
     * 获取所有菜单权限
     *
     * @return array
     */
    public function getAllMenus(): array
    {
        $tree = new Tree();
        $query = Permission::where('type', '<>', 'button')
            ->where('status', 1)
            ->orderBy('sort', 'asc');

        return $tree->list_to_tree(
            $query->get()->append(['meta'])->toArray(),
            0,
            'id',
            'parent_id'
        );
    }

    /**
     * 获取按钮权限列表
     *
     * @param int|null $parentId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getButtonPermissions(?int $parentId = null)
    {
        $query = Permission::where('type', 'button')->where('status', 1);

        if ($parentId !== null) {
            $query->where('parent_id', $parentId);
        }

        return $query->orderBy('sort', 'asc')->get();
    }

    /**
     * 导出权限节点数据
     *
     * @param array $ids
     * @return array
     */
    public function exportPermissions(array $ids = []): array
    {
        $query = Permission::query();

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        $permissions = $query->orderBy('sort', 'asc')->get();

        return $this->buildExportTree($permissions);
    }

    /**
     * 构建导出树形结构
     *
     * @param \Illuminate\Database\Eloquent\Collection $permissions
     * @param int $parentId
     * @return array
     */
    private function buildExportTree($permissions, int $parentId = 0): array
    {
        $tree = [];
        foreach ($permissions as $permission) {
            if ($permission->parent_id == $parentId) {
                $data = [
                    'title' => $permission->title,
                    'name' => $permission->name,
                    'path' => $permission->path,
                    'component' => $permission->component,
                    'type' => $permission->type,
                    'icon' => $permission->icon,
                    'sort' => $permission->sort,
                    'hidden' => $permission->hidden,
                    'affix' => $permission->affix,
                ];

                $children = $this->buildExportTree($permissions, $permission->id);
                if (!empty($children)) {
                    $data['children'] = $children;
                }

                $tree[] = $data;
            }
        }
        return $tree;
    }

    /**
     * 检查权限名称是否唯一
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function isNameUnique(string $name, ?int $excludeId = null): bool
    {
        $query = Permission::where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 检查权限标题是否唯一
     *
     * @param string $title
     * @param int|null $excludeId
     * @return bool
     */
    public function isTitleUnique(string $title, ?int $excludeId = null): bool
    {
        $query = Permission::where('title', $title);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 获取权限统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Permission::count();
        $menu = Permission::where('type', 'menu')->count();
        $button = Permission::where('type', 'button')->count();
        $link = Permission::where('type', 'link')->count();

        $active = Permission::where('status', 1)->count();
        $inactive = Permission::where('status', 0)->count();

        return [
            'total' => $total,
            'by_type' => [
                'menu' => $menu,
                'button' => $button,
                'link' => $link,
            ],
            'by_status' => [
                'active' => $active,
                'inactive' => $inactive,
            ],
        ];
    }

    /**
     * 批量排序
     *
     * @param array $data
     * @return bool
     */
    public function batchSort(array $data): bool
    {
        try {
            DB::beginTransaction();

            foreach ($data as $item) {
                Permission::where('id', $item['id'])->update(['sort' => $item['sort']]);
            }

            DB::commit();

            Log::info('批量排序权限节点成功', ['count' => count($data)]);

            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('批量排序权限节点失败', ['error' => $e->getMessage()]);
            throw new \Exception('批量排序失败: ' . $e->getMessage());
        }
    }
}
