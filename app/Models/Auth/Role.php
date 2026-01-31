<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\BaseModel;

/**
 * 角色模型
 */
class Role extends BaseModel
{
    use HasFactory;

    protected $table = 'auth_roles';
    protected $fillable = [
        'title',
        'name',
        'data_range',
        'sort',
        'status',
        'description'
    ];
    protected $hidden = ['deleted_at'];

    /**
     * 关联管理员
     */
    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(
            Admin::class,
            'auth_admins_roles',
            'role_id',
            'uid'
        );
    }

    /**
     * 关联权限
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'auth_roles_permissions',
            'role_id',
            'permission_id'
        );
    }

    /**
     * 检查角色是否有权限
     */
    public function hasPermission(string $permission): bool
    {
        return $this->permissions()->where('name', $permission)
            ->orWhere('path', $permission)
            ->exists();
    }

    /**
     * 获取角色权限ID数组
     */
    public function getPermissionIds(): array
    {
        return $this->permissions()->pluck('id')->toArray();
    }

    /**
     * 同步权限
     */
    public function syncPermissions(array $permissionIds): void
    {
        $this->permissions()->sync($permissionIds);
    }

    /**
     * 添加权限
     */
    public function attachPermissions(array $permissionIds): void
    {
        $this->permissions()->attach($permissionIds);
    }

    /**
     * 移除权限
     */
    public function detachPermissions(array $permissionIds): void
    {
        $this->permissions()->detach($permissionIds);
    }
}
