<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\Auth;

use App\Models\Auth\Department;
use App\Support\Tree;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 部门服务类
 */
class DepartmentService
{
    /**
     * 获取部门列表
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
        if ($request->filled('status')) {
            $map[] = ['status', '=', $request->input('status')];
        }

        $query = Department::with(['members'])
            ->where($map)
            ->orderBy('sort', 'asc')
            ->orderBy('id', 'desc');

        // 是否返回树形结构
        if ($request->input('is_tree', 0) == 1) {
            $tree = new Tree();
            return $tree->list_to_tree(
                $query->get()->toArray(),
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
            'data' => $query->offset($offset)->limit($limit)->get()
        ];
    }

    /**
     * 创建部门
     *
     * @param \Illuminate\Http\Request $request
     * @return Department
     * @throws \Exception
     */
    public function create($request): Department
    {
        $request->validate([
            'title' => 'required|unique:auth_departments,title',
            'name' => 'required|alpha_dash:ascii|unique:auth_departments,name',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['status'] = $data['status'] ?? 1;
            $data['sort'] = $data['sort'] ?? 0;
            $data['parent_id'] = $data['parent_id'] ?? 0;

            $department = Department::create($data);

            DB::commit();

            Log::info('创建部门成功', ['id' => $department->id, 'name' => $department->name]);

            return $department->load(['parent', 'members']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('创建部门失败', ['error' => $e->getMessage()]);
            throw new \Exception('创建部门失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新部门
     *
     * @param \Illuminate\Http\Request $request
     * @return Department
     * @throws \Exception
     */
    public function update($request): Department
    {
        try {
            $department = Department::findOrFail($request->input('id'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('部门不存在');
        }

        try {
            DB::beginTransaction();

            // 允许更新的字段
            $fillable = ['title', 'name', 'parent_id', 'status', 'sort', 'description'];

            foreach ($fillable as $field) {
                if ($request->filled($field)) {
                    $department->{$field} = $request->input($field);
                }
            }

            // 防止循环引用
            if ($request->filled('parent_id') && $request->input('parent_id') == $department->id) {
                throw new \Exception('不能将部门设置为自己的子部门');
            }

            $department->save();

            DB::commit();

            Log::info('更新部门成功', ['id' => $department->id, 'name' => $department->name]);

            return $department->load(['parent', 'members']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('更新部门失败', ['id' => $request->input('id'), 'error' => $e->getMessage()]);
            throw new \Exception('更新部门失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除部门
     *
     * @param \Illuminate\Http\Request $request
     * @return bool
     * @throws \Exception
     */
    public function delete($request): bool
    {
        if ($request->filled('id')) {
            try {
                $department = Department::findOrFail($request->input('id'));

                // 检查是否有子部门
                if ($department->hasChildren()) {
                    throw new \Exception('该部门下有子部门，无法删除');
                }

                // 检查是否有成员
                if ($department->hasMembers()) {
                    throw new \Exception('该部门下有成员，无法删除');
                }

                $department->delete();

                Log::info('删除部门成功', ['id' => $department->id, 'name' => $department->name]);

                return true;
            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                throw new \Exception('部门不存在');
            }
        }

        if ($request->filled('ids')) {
            try {
                $departments = Department::whereIn('id', $request->input('ids'))->get();

                foreach ($departments as $department) {
                    // 检查是否有子部门
                    if ($department->hasChildren()) {
                        throw new \Exception("部门「{$department->title}」下有子部门，无法删除");
                    }

                    // 检查是否有成员
                    if ($department->hasMembers()) {
                        throw new \Exception("部门「{$department->title}」下有成员，无法删除");
                    }

                    $department->delete();

                    Log::info('删除部门成功', ['id' => $department->id, 'name' => $department->name]);
                }

                return true;
            } catch (\Throwable $e) {
                Log::error('批量删除部门失败', ['ids' => $request->input('ids'), 'error' => $e->getMessage()]);
                throw new \Exception('批量删除部门失败: ' . $e->getMessage());
            }
        }

        throw new \Exception('参数错误');
    }

    /**
     * 获取部门详情
     *
     * @param int $id
     * @return Department
     * @throws \Exception
     */
    public function getDetail(int $id): Department
    {
        try {
            return Department::with(['parent', 'children', 'members'])->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('部门不存在');
        }
    }

    /**
     * 获取树形结构的部门
     *
     * @param array $where
     * @return array
     */
    public function getTree(array $where = []): array
    {
        return Department::getTree($where);
    }

    /**
     * 移动部门
     *
     * @param int $id
     * @param int $newParentId
     * @return bool
     * @throws \Exception
     */
    public function move(int $id, int $newParentId): bool
    {
        try {
            $department = Department::findOrFail($id);
            $department->moveTo($newParentId);

            Log::info('移动部门成功', ['id' => $id, 'new_parent_id' => $newParentId]);

            return true;
        } catch (\Throwable $e) {
            Log::error('移动部门失败', ['id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('移动部门失败: ' . $e->getMessage());
        }
    }

    /**
     * 复制部门
     *
     * @param int $id
     * @param int|null $newParentId
     * @return Department
     * @throws \Exception
     */
    public function copy(int $id, ?int $newParentId = null): Department
    {
        try {
            $originalDepartment = Department::with('children')->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('部门不存在');
        }

        try {
            DB::beginTransaction();

            $newDepartment = $originalDepartment->copy($newParentId ?? $originalDepartment->parent_id);

            DB::commit();

            Log::info('复制部门成功', [
                'original_id' => $originalDepartment->id,
                'new_id' => $newDepartment->id
            ]);

            return $newDepartment->load(['parent', 'members']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('复制部门失败', ['id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('复制部门失败: ' . $e->getMessage());
        }
    }

    /**
     * 批量更新部门状态
     *
     * @param array $ids
     * @param int $status
     * @return int
     */
    public function batchUpdateStatus(array $ids, int $status): int
    {
        return Department::whereIn('id', $ids)->update(['status' => $status]);
    }

    /**
     * 搜索部门
     *
     * @param string $keyword
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchDepartments(string $keyword, int $limit = 10)
    {
        return Department::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('name', 'like', '%' . $keyword . '%')
            ->where('status', 1)
            ->limit($limit)
            ->get(['id', 'title', 'name', 'description']);
    }

    /**
     * 获取所有部门（用于下拉选择）
     *
     * @param bool $onlyActive
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllDepartments(bool $onlyActive = true)
    {
        $query = Department::query();

        if ($onlyActive) {
            $query->where('status', 1);
        }

        return $query->orderBy('sort', 'asc')->get(['id', 'title', 'name']);
    }

    /**
     * 获取部门下的所有成员
     *
     * @param int $departmentId
     * @param bool $includeChildren
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getDepartmentMembers(int $departmentId, bool $includeChildren = false)
    {
        $department = Department::findOrFail($departmentId);

        if ($includeChildren) {
            return $department->getAllMembers();
        }

        return $department->members;
    }

    /**
     * 获取部门成员数量
     *
     * @param int $departmentId
     * @param bool $includeChildren
     * @return int
     */
    public function getDepartmentMembersCount(int $departmentId, bool $includeChildren = false): int
    {
        $department = Department::findOrFail($departmentId);

        if ($includeChildren) {
            return $department->getAllMembersCount();
        }

        return $department->getMembersCount();
    }

    /**
     * 检查部门名称是否唯一
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function isNameUnique(string $name, ?int $excludeId = null): bool
    {
        $query = Department::where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 检查部门标题是否唯一
     *
     * @param string $title
     * @param int|null $excludeId
     * @return bool
     */
    public function isTitleUnique(string $title, ?int $excludeId = null): bool
    {
        $query = Department::where('title', $title);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * 获取部门路径
     *
     * @param int $id
     * @return string
     */
    public function getDepartmentPath(int $id): string
    {
        $department = Department::findOrFail($id);
        return $department->getPath();
    }

    /**
     * 获取部门统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Department::count();
        $active = Department::where('status', 1)->count();
        $inactive = Department::where('status', 0)->count();

        // 获取每个部门的成员数量
        $byMemberCount = Department::withCount('members')
            ->orderBy('members_count', 'desc')
            ->limit(10)
            ->get(['id', 'title', 'name', 'members_count']);

        // 获取部门深度分布
        $byDepth = [];
        $departments = Department::all();
        foreach ($departments as $dept) {
            $depth = $dept->getDepth();
            if (!isset($byDepth[$depth])) {
                $byDepth[$depth] = 0;
            }
            $byDepth[$depth]++;
        }

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'top_by_member_count' => $byMemberCount,
            'by_depth' => $byDepth,
        ];
    }

    /**
     * 批量导入部门
     *
     * @param array $departments
     * @return array
     */
    public function importDepartments(array $departments): array
    {
        $successCount = 0;
        $failCount = 0;
        $errors = [];

        foreach ($departments as $index => $deptData) {
            try {
                $deptData['status'] = $deptData['status'] ?? 1;
                $deptData['sort'] = $deptData['sort'] ?? 0;
                $deptData['parent_id'] = $deptData['parent_id'] ?? 0;

                Department::create($deptData);

                $successCount++;
            } catch (\Throwable $e) {
                $failCount++;
                $errors[] = [
                    'row' => $index + 1,
                    'name' => $deptData['name'] ?? '',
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
     * 导出部门数据
     *
     * @param array $ids
     * @return \Illuminate\Support\Collection
     */
    public function exportDepartments(array $ids = [])
    {
        $query = Department::with(['parent', 'members']);

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        return $query->get()->map(function ($department) {
            return [
                'id' => $department->id,
                'title' => $department->title,
                'name' => $department->name,
                'parent' => $department->parent ? $department->parent->title : '',
                'sort' => $department->sort,
                'status' => $department->status == 1 ? '启用' : '禁用',
                'description' => $department->description,
                'members_count' => $department->members()->count(),
                'path' => $department->getPath(),
                'depth' => $department->getDepth(),
                'created_at' => $department->created_at
            ];
        });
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
                Department::where('id', $item['id'])->update(['sort' => $item['sort']]);
            }

            DB::commit();

            Log::info('批量排序部门成功', ['count' => count($data)]);

            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('批量排序部门失败', ['error' => $e->getMessage()]);
            throw new \Exception('批量排序失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取部门及其子孙部门ID
     *
     * @param int $departmentId
     * @return array
     */
    public function getDepartmentTreeIds(int $departmentId): array
    {
        $department = Department::findOrFail($departmentId);
        return $department->getAllDepartmentIds();
    }
}
