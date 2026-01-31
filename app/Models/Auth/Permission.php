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
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\BaseModel;

/**
 * 权限模型
 */
class Permission extends BaseModel
{
    use HasFactory;

    protected $table = 'auth_permissions';
    protected $fillable = [
        'title',
        'name',
        'parent_id',
        'path',
        'component',
        'redirect',
        'hidden_breadcrumb',
        'hidden',
        'affix',
        'color',
        'fullpage',
        'icon',
        'status',
        'sort',
        'type'
    ];
    protected $hidden = ['deleted_at'];

    /**
     * 元数据属性
     */
    protected function meta(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $data) => [
                'id' => $data['id'],
                'parent_id' => $data['parent_id'],
                'title' => $data['title'],
                'hidden_breadcrumb' => $data['hidden_breadcrumb'] ?? false,
                'hidden' => $data['hidden'] ?? false,
                'affix' => $data['affix'] ?? false,
                'color' => $data['color'] ?? null,
                'fullpage' => $data['fullpage'] ?? false,
                'icon' => $data['icon'] ?? 'AIconFileTextOutlined',
            ],
        );
    }

    /**
     * 关联父级权限
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'parent_id', 'id');
    }

    /**
     * 关联子权限
     */
    public function children(): HasMany
    {
        return $this->hasMany(Permission::class, 'parent_id', 'id')
            ->orderBy('sort', 'asc');
    }

    /**
     * 关联角色
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'auth_roles_permissions',
            'permission_id',
            'role_id'
        );
    }

    /**
     * 递归获取所有子权限
     */
    public function getAllChildren(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->children()->with('getAllChildren')->get();
    }

    /**
     * 获取树形结构
     */
    public static function getTree(array $where = []): array
    {
        $query = self::query();

        foreach ($where as $field => $value) {
            $query->where($field, $value);
        }

        $permissions = $query->orderBy('sort', 'asc')->get();

        return self::buildTree($permissions);
    }

    /**
     * 构建树形结构
     */
    public static function buildTree($items, $parentId = 0): array
    {
        $tree = [];
        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $children = self::buildTree($items, $item->id);
                if ($children) {
                    $item->children = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }

    /**
     * 根据路径获取权限
     */
    public static function findByPath(string $path): ?self
    {
        return self::where('path', $path)->first();
    }

    /**
     * 根据名称获取权限
     */
    public static function findByName(string $name): ?self
    {
        return self::where('name', $name)->first();
    }

    /**
     * 获取所有菜单权限（非按钮权限）
     */
    public static function getMenuPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('type', '<>', 'button')
            ->where('status', 1)
            ->orderBy('sort', 'asc')
            ->get();
    }

    /**
     * 获取用户权限列表
     */
    public static function getUserPermissions(int $userId): array
    {
        $user = Admin::findOrFail($userId);

        if ($user->isSuperAdmin()) {
            return self::where('status', 1)->get()->toArray();
        }

        return $user->permissions()->toArray();
    }

    /**
     * 批量创建权限
     */
    public static function bulkCreate(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            self::create($permission);
        }
        return true;
    }

    /**
     * 复制权限结构
     */
    public function copy(int $newParentId = 0): self
    {
        $newPermission = $this->replicate();
        $newPermission->parent_id = $newParentId;
        $newPermission->title = $newPermission->title . ' (副本)';
        $newPermission->name = $newPermission->name . '_copy_' . time();
        $newPermission->save();

        // 复制子权限
        foreach ($this->children as $child) {
            $child->copy($newPermission->id);
        }

        return $newPermission;
    }
}
