<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\Auth;

use App\Models\Auth\Role;
use App\Support\Tree;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 角色服务类
 */
class RoleService
{
    /**
     * 获取角色列表
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Database\Eloquent\Collection
     */
    public function getDataList($request)
    {
        $map = [];

        if ($request->filled('title')) {
            $map[] = ['title', 'like', '%' . $request->input('title') . '%'];
        }
        if ($request->filled('name')) {
            $map[] = ['name', 'like', '%' . $request->input('name') . '%'];
        }
        if ($request->filled('status')) {
            $map[] = ['status', '=', $request->input('status')];
        }

        $query = Role::where($map)->orderBy('sort', 'asc');

        // 是否返回树形结构
        if ($request->input('is_tree', 0) == 1) {
            return $query->get();
        }

        // 是否分页
        if ($request->filled('page')) {
            $limit = $request->input('limit', 10);
            $page = $request->input('page', 1);
            $offset = ($page - 1) * $limit;

            $total = $query->count();
            $data = $query->offset($offset)->limit($limit)->get();

            return [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'data' => $data
            ];
        }

        return $query->with(['permissions'])->get();
    }

    /**
     * 创建角色
     *
     * @param \Illuminate\Http\Request $request
     * @return Role
     * @throws \Exception
     */
    public function create($request): Role
    {
        $request->validate([
            'title' => 'required|unique:auth_roles,title',
            'name' => 'required|alpha_dash:ascii|unique:auth_roles,name',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['status'] = $data['status'] ?? 1;
            $data['sort'] = $data['sort'] ?? 0;

            $role = Role::create($data);

            // 同步权限
            if ($request->filled('permissions')) {
                $role->permissions()->sync($request->input('permissions'));
            }

            DB::commit();

            Log::info('创建角色成功', ['id' => $role->id, 'name' => $role->name]);

            return $role->load(['permissions']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('创建角色失败', ['error' => $e->getMessage()]);
            throw new \Exception('创建角色失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新角色
     *
     * @param \Illuminate\Http\Request $request
     * @return Role
     * @throws \Exception
     */
    public function update($request): Role
    {
        $request->validate([
            'title' => 'required|unique:auth_roles,title,' . $request->input('id'),
            'name' => 'required|alpha_dash:ascii|unique:auth_roles,name,' . $request->input('id'),
        ]);

        try {
            $role = Role::findOrFail($request->input('id'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('角色不存在');
        }

        try {
            DB::beginTransaction();

            // 允许更新的字段
            $fillable = ['title', 'name', 'data_range', 'sort', 'status', 'description'];

            foreach ($fillable as $field) {
                if ($request->filled($field)) {
                    $role->{$field} = $request->input($field);
                }
            }

            $role->save();

            // 同步权限
            if ($request->filled('permissions')) {
                $role->permissions()->sync($request->input('permissions'));
            }

            DB::commit();

            Log::info('更新角色成功', ['id' => $role->id, 'name' => $role->name]);

            return $role->load(['permissions']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('更新角色失败', ['id' => $request->input('id'), 'error' => $e->getMessage()]);
            throw new \Exception('更新角色失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除角色
     *
     * @param \Illuminate\Http\Request $request
     * @return bool
     * @throws \Exception
     */
    public function delete($request): bool
    {
        if ($request->filled('id')) {
            try {
                $role = Role::findOrFail($request->input('id'));

                // 检查是否有用户使用该角色
                if ($role->admins()->count() > 0) {
                    throw new \Exception('该角色下有用户，无法删除');
                }

                $role->permissions()->detach();
                $role->admins()->detach();
                $role->delete();

                Log::info('删除角色成功', ['id' => $role->id, 'name' => $role->name]);

                return true;
            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                throw new \Exception('角色不存在');
            }
        }

        if ($request->filled('ids')) {
            try {
                $roles = Role::whereIn('id', $request->input('ids'))->get();

                foreach ($roles as $role) {
                    // 检查是否有用户使用该角色
                    if ($role->admins()->count() > 0) {
                        throw new \Exception("角色「{$role->title}」下有用户，无法删除");
                    }

                    $role->permissions()->detach();
                    $role->admins()->detach();
                    $role->delete();

                    Log::info('删除角色成功', ['id' => $role->id, 'name' => $role->name]);
                }

                return true;
            } catch (\Throwable $e) {
                Log::error('批量删除角色失败', ['ids' => $request->input('ids'), 'error' => $e->getMessage()]);
                throw new \Exception('批量删除角色失败: ' . $e->getMessage());
            }
        }

        throw new \Exception('参数错误');
    }

    /**
     * 角色授权
     *
     * @param \Illuminate\Http\Request $request
     * @return Role
     * @throws \Exception
     */
    public function auth($request): Role
    {
        try {
            $role = Role::with(['permissions'])->findOrFail($request->input('id'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('角色不存在');
        }

        try {
            DB::beginTransaction();

            // 更新数据范围
            if ($request->filled('data_range')) {
                $role->data_range = $request->input('data_range');
            }

            // 同步权限
            if ($request->filled('permissions')) {
                $role->permissions()->sync($request->input('permissions'));
            }

            $role->save();

            DB::commit();

            Log::info('角色授权成功', ['id' => $role->id, 'name' => $role->name]);

            return $role->load(['permissions']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('角色授权失败', ['id' => $request->input('id'), 'error' => $e->getMessage()]);
            throw new \Exception('角色授权失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取角色详情
     *
     * @param int $id
     * @return Role
     * @throws \Exception
     */
    public function getDetail(int $id): Role
    {
        try {
            return Role::with(['permissions', 'admins'])->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('角色不存在');
        }
    }

    /**
     * 获取角色权限ID列表
     *
     * @param int $id
     * @return array
     */
    public function getPermissionIds(int $id): array
    {
        $role = Role::findOrFail($id);
        return $role->getPermissionIds();
    }

    /**
     * 复制角色
     *
     * @param int $id
     * @return Role
     * @throws \Exception
     */
    public function copy(int $id): Role
    {
        try {
            $originalRole = Role::with(['permissions'])->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('角色不存在');
        }

        try {
            DB::beginTransaction();

            $newRole = $originalRole->replicate();
            $newRole->title = $originalRole->title . ' (副本)';
            $newRole->name = $originalRole->name . '_copy_' . time();
            $newRole->save();

            // 复制权限
            $permissionIds = $originalRole->getPermissionIds();
            if (!empty($permissionIds)) {
                $newRole->permissions()->sync($permissionIds);
            }

            DB::commit();

            Log::info('复制角色成功', [
                'original_id' => $originalRole->id,
                'new_id' => $newRole->id,
                'new_name' => $newRole->name
            ]);

            return $newRole->load(['permissions']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('复制角色失败', ['id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('复制角色失败: ' . $e->getMessage());
        }
    }

    /**
     * 批量更新角色状态
     *
     * @param array $ids
     * @param int $status
     * @return int
     */
    public function batchUpdateStatus(array $ids, int $status): int
    {
        return Role::whereIn('id', $ids)->update(['status' => $status]);
    }

    /**
     * 获取角色统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Role::count();
        $active = Role::where('status', 1)->count();
        $inactive = Role::where('status', 0)->count();

        // 获取每个角色的用户数量
        $byUserCount = Role::withCount('admins')
            ->orderBy('admins_count', 'desc')
            ->limit(10)
            ->get(['id', 'title', 'name', 'admins_count']);

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'top_by_user_count' => $byUserCount,
        ];
    }

    /**
     * 搜索角色
     *
     * @param string $keyword
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchRoles(string $keyword, int $limit = 10)
    {
        return Role::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('name', 'like', '%' . $keyword . '%')
            ->where('status', 1)
            ->limit($limit)
            ->get(['id', 'title', 'name', 'description']);
    }

    /**
     * 获取所有角色（用于下拉选择）
     *
     * @param bool $onlyActive
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllRoles(bool $onlyActive = true)
    {
        $query = Role::query();

        if ($onlyActive) {
            $query->where('status', 1);
        }

        return $query->orderBy('sort', 'asc')->get(['id', 'title', 'name']);
    }

    /**
     * 检查角色名称是否唯一
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function isNameUnique(string $name, ?int $excludeId = null): bool
    {
        $query = Role::where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 检查角色标题是否唯一
     *
     * @param string $title
     * @param int|null $excludeId
     * @return bool
     */
    public function isTitleUnique(string $title, ?int $excludeId = null): bool
    {
        $query = Role::where('title', $title);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 获取角色的所有用户
     *
     * @param int $roleId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRoleUsers(int $roleId)
    {
        return Role::findOrFail($roleId)
            ->admins()
            ->with(['department'])
            ->get();
    }

    /**
     * 批量导入角色
     *
     * @param array $roles
     * @return array
     */
    public function importRoles(array $roles): array
    {
        $successCount = 0;
        $failCount = 0;
        $errors = [];

        foreach ($roles as $index => $roleData) {
            try {
                $roleData['status'] = $roleData['status'] ?? 1;
                $roleData['sort'] = $roleData['sort'] ?? 0;

                $role = Role::create($roleData);

                if (!empty($roleData['permissions'])) {
                    $role->permissions()->sync($roleData['permissions']);
                }

                $successCount++;
            } catch (\Throwable $e) {
                $failCount++;
                $errors[] = [
                    'row' => $index + 1,
                    'name' => $roleData['name'] ?? '',
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'success_count' => $successCount,
            'fail_count' => $failCount,
            'errors' => $errors
        ];
    }

    /**
     * 导出角色数据
     *
     * @param array $ids
     * @return \Illuminate\Support\Collection
     */
    public function exportRoles(array $ids = [])
    {
        $query = Role::with(['permissions']);

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        return $query->get()->map(function ($role) {
            return [
                'id' => $role->id,
                'title' => $role->title,
                'name' => $role->name,
                'data_range' => $role->data_range,
                'sort' => $role->sort,
                'status' => $role->status == 1 ? '启用' : '禁用',
                'description' => $role->description,
                'permissions' => $role->permissions->pluck('title')->implode(','),
                'admins_count' => $role->admins()->count(),
                'created_at' => $role->created_at
            ];
        });
    }
}
