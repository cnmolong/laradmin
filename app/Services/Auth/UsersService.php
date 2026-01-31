<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\Auth;

use App\Models\Auth\Admin;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * 用户服务类
 */
class UsersService
{
    /**
     * 获取用户列表
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function getDataList($request): array
    {
        $map = [];

        // 构建查询条件
        if ($request->filled('username')) {
            $map[] = ['username', 'like', '%' . $request->input('username') . '%'];
        }
        if ($request->filled('nickname')) {
            $map[] = ['nickname', 'like', '%' . $request->input('nickname') . '%'];
        }
        if ($request->filled('mobile')) {
            $map[] = ['mobile', 'like', '%' . $request->input('mobile') . '%'];
        }
        if ($request->filled('email')) {
            $map[] = ['email', 'like', '%' . $request->input('email') . '%'];
        }
        if ($request->filled('department_id')) {
            $map[] = ['department_id', '=', $request->input('department_id')];
        }
        if ($request->filled('status')) {
            $map[] = ['status', '=', $request->input('status')];
        }

        $query = Admin::where($map)
            ->orderBy('uid', 'desc');

        // 分页参数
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

    /**
     * 创建用户
     *
     * @param \Illuminate\Http\Request $request
     * @return Admin
     * @throws \Exception
     */
    public function create($request): Admin
    {
        // 验证数据
        $request->validate([
            'username' => 'required|unique:auth_admins,username',
            'password' => 'required|min:6',
            'email' => 'nullable|email|unique:auth_admins,email',
            'mobile' => 'nullable|regex:/^1[3-9]\d{9}$/|unique:auth_admins,mobile',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['status'] = $data['status'] ?? 1;
            $data['last_login_at'] = now()->toDateTimeString();
            $data['last_login_ip'] = $request->ip();

            $admin = Admin::create($data);

            // 同步角色
            if ($request->filled('roles_id')) {
                $admin->roles()->sync($request->input('roles_id'));
            }

            DB::commit();

            Log::info('创建用户成功', ['uid' => $admin->uid, 'username' => $admin->username]);

            return $admin->load(['department', 'roles']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('创建用户失败', ['error' => $e->getMessage()]);
            throw new \Exception('创建用户失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新用户
     *
     * @param \Illuminate\Http\Request $request
     * @return Admin
     * @throws \Exception
     */
    public function update($request): Admin
    {
        $request->validate([
            'username' => 'required|unique:auth_admins,username,' . $request->input('uid') . ',uid',
            'email' => 'nullable|email|unique:auth_admins,email,' . $request->input('uid') . ',uid',
            'mobile' => 'nullable|regex:/^1[3-9]\d{9}$/|unique:auth_admins,mobile,' . $request->input('uid') . ',uid',
        ]);

        try {
            $admin = Admin::findOrFail($request->input('uid'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('用户不存在');
        }

        try {
            DB::beginTransaction();

            // 允许更新的字段
            $fillable = [
                'username', 'nickname', 'email', 'mobile', 'avatar',
                'department_id', 'remark', 'status'
            ];

            foreach ($fillable as $field) {
                if ($request->filled($field)) {
                    $admin->{$field} = $request->input($field);
                }
            }

            // 更新密码
            if ($request->filled('password')) {
                $admin->password = $request->input('password');
            }

            $admin->save();

            // 同步角色
            if ($request->filled('roles_id')) {
                $admin->roles()->sync($request->input('roles_id'));
            }

            DB::commit();

            Log::info('更新用户成功', ['uid' => $admin->uid, 'username' => $admin->username]);

            return $admin->load(['department', 'roles']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('更新用户失败', ['uid' => $request->input('uid'), 'error' => $e->getMessage()]);
            throw new \Exception('更新用户失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除用户
     *
     * @param \Illuminate\Http\Request $request
     * @return bool
     * @throws \Exception
     */
    public function delete($request): bool
    {
        // 检查超级管理员
        $superAdminId = (int)env('ADMIN_ID', 1);

        if ($request->filled('id')) {
            if ($request->input('id') == $superAdminId) {
                throw new \Exception('超级管理员不能删除');
            }

            try {
                $admin = Admin::findOrFail($request->input('id'));
                $admin->roles()->detach();
                $admin->delete();

                Log::info('删除用户成功', ['uid' => $admin->uid, 'username' => $admin->username]);

                return true;
            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                throw new \Exception('用户不存在');
            }
        }

        if ($request->filled('ids')) {
            if (in_array($superAdminId, $request->input('ids'))) {
                throw new \Exception('超级管理员不能删除');
            }

            try {
                $admins = Admin::whereIn('uid', $request->input('ids'))->get();

                foreach ($admins as $admin) {
                    $admin->roles()->detach();
                    $admin->delete();

                    Log::info('删除用户成功', ['uid' => $admin->uid, 'username' => $admin->username]);
                }

                return true;
            } catch (\Throwable $e) {
                Log::error('批量删除用户失败', ['ids' => $request->input('ids'), 'error' => $e->getMessage()]);
                throw new \Exception('批量删除用户失败: ' . $e->getMessage());
            }
        }

        throw new \Exception('参数错误');
    }

    /**
     * 修改密码
     *
     * @param \Illuminate\Http\Request $request
     * @return Admin
     * @throws \Exception
     */
    public function upPassword($request): Admin
    {
        $request->validate([
            'password' => 'required|min:6',
        ]);

        try {
            $admin = Admin::findOrFail($request->input('uid'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('用户不存在');
        }

        $admin->password = $request->input('password');
        $admin->save();

        Log::info('修改密码成功', ['uid' => $admin->uid, 'username' => $admin->username]);

        return $admin;
    }

    /**
     * 设置角色
     *
     * @param \Illuminate\Http\Request $request
     * @return Admin
     * @throws \Exception
     */
    public function uprole($request): Admin
    {
        try {
            $admin = Admin::with(['roles'])->findOrFail($request->input('uid'));
            $admin->roles()->sync($request->input('roles'));

            Log::info('设置角色成功', ['uid' => $admin->uid, 'roles' => $request->input('roles')]);

            return $admin->load(['roles']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('用户不存在');
        }
    }

    /**
     * 获取用户详情
     *
     * @param int $uid
     * @return Admin
     * @throws \Exception
     */
    public function getDetail(int $uid): Admin
    {
        try {
            return Admin::with(['department', 'roles.permissions'])->findOrFail($uid);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new \Exception('用户不存在');
        }
    }

    /**
     * 更新登录信息
     *
     * @param Admin $admin
     * @param string $ip
     * @return bool
     */
    public function updateLoginInfo(Admin $admin, string $ip): bool
    {
        $admin->last_login_at = now()->toDateTimeString();
        $admin->last_login_ip = $ip;
        $admin->save();

        return true;
    }

    /**
     * 获取用户权限树
     *
     * @param int $uid
     * @return array
     */
    public function getUserPermissionTree(int $uid): array
    {
        $admin = Admin::findOrFail($uid);

        if ($admin->isSuperAdmin()) {
            return \App\Models\Auth\Permission::getTree(['status' => 1]);
        }

        $permissionIds = [];
        foreach ($admin->roles as $role) {
            $permissionIds = array_merge($permissionIds, $role->getPermissionIds());
        }

        $permissionIds = array_unique($permissionIds);

        $permissions = \App\Models\Auth\Permission::whereIn('id', $permissionIds)
            ->where('status', 1)
            ->orderBy('sort', 'asc')
            ->get();

        return \App\Models\Auth\Permission::buildTree($permissions);
    }

    /**
     * 批量导入用户
     *
     * @param array $users
     * @return array
     */
    public function importUsers(array $users): array
    {
        $successCount = 0;
        $failCount = 0;
        $errors = [];

        foreach ($users as $index => $userData) {
            try {
                $userData['password'] = $userData['password'] ?? '123456';
                $userData['status'] = $userData['status'] ?? 1;

                $admin = Admin::create($userData);

                if (!empty($userData['roles'])) {
                    $admin->roles()->sync($userData['roles']);
                }

                $successCount++;
            } catch (\Throwable $e) {
                $failCount++;
                $errors[] = [
                    'row' => $index + 1,
                    'username' => $userData['username'] ?? '',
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
     * 导出用户数据
     *
     * @param array $uids
     * @return \Illuminate\Support\Collection
     */
    public function exportUsers(array $uids = []): \Illuminate\Support\Collection
    {
        $query = Admin::with(['department', 'roles']);

        if (!empty($uids)) {
            $query->whereIn('uid', $uids);
        }

        return $query->get()->map(function ($admin) {
            return [
                'uid' => $admin->uid,
                'username' => $admin->username,
                'nickname' => $admin->nickname,
                'email' => $admin->email,
                'mobile' => $admin->mobile,
                'department' => $admin->department ? $admin->department->title : '',
                'roles' => $admin->roles->pluck('title')->implode(','),
                'status' => $admin->status == 1 ? '启用' : '禁用',
                'last_login_at' => $admin->last_login_at,
                'created_at' => $admin->created_at
            ];
        });
    }

    /**
     * 搜索用户
     *
     * @param string $keyword
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function searchUsers(string $keyword, int $limit = 10): \Illuminate\Support\Collection
    {
        return Admin::where('username', 'like', '%' . $keyword . '%')
            ->orWhere('nickname', 'like', '%' . $keyword . '%')
            ->orWhere('mobile', 'like', '%' . $keyword . '%')
            ->limit($limit)
            ->get(['uid', 'username', 'nickname', 'avatar']);
    }

    /**
     * 批量更新用户状态
     *
     * @param array $uids
     * @param int $status
     * @return int
     */
    public function batchUpdateStatus(array $uids, int $status): int
    {
        $superAdminId = (int)env('ADMIN_ID', 1);

        // 过滤超级管理员
        $uids = array_filter($uids, fn($uid) => $uid != $superAdminId);

        return Admin::whereIn('uid', $uids)->update(['status' => $status]);
    }

    /**
     * 获取用户统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Admin::count();
        $active = Admin::where('status', 1)->count();
        $inactive = Admin::where('status', 0)->count();

        // 按部门统计
        $byDepartment = Admin::selectRaw('department_id, COUNT(*) as count')
            ->with('department:id,title')
            ->groupBy('department_id')
            ->get();

        // 按角色统计
        $byRole = DB::table('auth_admins_roles as ar')
            ->selectRaw('role_id, COUNT(*) as count')
            ->join('auth_roles as r', 'ar.role_id', '=', 'r.id')
            ->select('ar.role_id', 'r.title', DB::raw('COUNT(*) as count'))
            ->groupBy('ar.role_id', 'r.title')
            ->get();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'by_department' => $byDepartment,
            'by_role' => $byRole,
        ];
    }
}
