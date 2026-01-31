<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Models\Auth;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Hash;
use App\Traits\ModelTrait;

/**
 * 管理员模型
 */
class Admin extends Authenticatable implements JWTSubject
{
    use Notifiable, ModelTrait, HasFactory;

    protected $table = 'auth_admins';
    protected $primaryKey = 'uid';
    protected $fillable = [
        'username',
        'nickname',
        'email',
        'mobile',
        'password',
        'department_id',
        'avatar',
        'status',
        'remark',
        'last_login_at',
        'last_login_ip'
    ];
    protected $hidden = ['password', 'deleted_at'];
    protected $with = ['department', 'roles'];

    /**
     * 获取将存储在JWT主题声明中的标识符
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * 返回一个键值数组，包含任何要添加到JWT的自定义声明
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    /**
     * 密码属性修改器
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Hash::make($value),
        );
    }

    /**
     * 关联部门
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    /**
     * 关联角色
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'auth_admins_roles',
            'uid',
            'role_id'
        );
    }

    /**
     * 关联权限
     */
    public function permissions()
    {
        return $this->roles()
            ->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten()
            ->unique('id')
            ->values();
    }

    /**
     * 检查用户是否有权限
     */
    public function hasPermission(string $permission): bool
    {
        $permissions = $this->permissions();
        return $permissions->contains('name', $permission) ||
               $permissions->contains('path', $permission);
    }

    /**
     * 检查用户是否为超级管理员
     */
    public function isSuperAdmin(): bool
    {
        return $this->uid === (int)env('ADMIN_ID', 1);
    }

    /**
     * 获取用户信息
     */
    public function getProfile(): array
    {
        return [
            'uid' => $this->uid,
            'username' => $this->username,
            'nickname' => $this->nickname,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'avatar' => $this->avatar,
            'department_id' => $this->department_id,
            'department' => $this->department,
            'roles' => $this->roles,
            'permissions' => $this->permissions(),
            'status' => $this->status,
            'last_login_at' => $this->last_login_at,
            'last_login_ip' => $this->last_login_ip,
        ];
    }
}
