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
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\BaseModel;

/**
 * 部门模型
 */
class Department extends BaseModel
{
    use HasFactory;

    protected $table = 'auth_departments';
    protected $fillable = [
        'title',
        'name',
        'parent_id',
        'status',
        'sort',
        'description'
    ];
    protected $hidden = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
            'sort' => 'integer',
            'status' => 'integer',
        ];
    }

    /**
     * 关联父级部门
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id', 'id');
    }

    /**
     * 关联子部门
     */
    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id', 'id')
            ->orderBy('sort', 'asc');
    }

    /**
     * 关联部门成员
     */
    public function members(): HasMany
    {
        return $this->hasMany(Admin::class, 'department_id', 'uid');
    }

    /**
     * 获取所有子孙部门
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

        $departments = $query->orderBy('sort', 'asc')->get();

        return self::buildTree($departments);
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
     * 根据名称获取部门
     */
    public static function findByName(string $name): ?self
    {
        return self::where('name', $name)->first();
    }

    /**
     * 获取部门下所有用户（包含子部门）
     */
    public function getAllMembers(): \Illuminate\Database\Eloquent\Collection
    {
        $departmentIds = $this->getAllDepartmentIds();
        return Admin::whereIn('department_id', $departmentIds)->get();
    }

    /**
     * 获取所有子孙部门ID（包含自己）
     */
    public function getAllDepartmentIds(): array
    {
        $ids = [$this->id];
        $children = $this->children;

        foreach ($children as $child) {
            $ids = array_merge($ids, $child->getAllDepartmentIds());
        }

        return $ids;
    }

    /**
     * 获取部门路径
     */
    public function getPath(): string
    {
        $path = [];
        $current = $this;

        while ($current->parent) {
            array_unshift($path, $current->title);
            $current = $current->parent;
        }

        array_unshift($path, $current->title);

        return implode(' > ', $path);
    }

    /**
     * 获取部门深度
     */
    public function getDepth(): int
    {
        $depth = 0;
        $current = $this;

        while ($current->parent) {
            $depth++;
            $current = $current->parent;
        }

        return $depth;
    }

    /**
     * 检查是否为根部门
     */
    public function isRoot(): bool
    {
        return $this->parent_id === 0;
    }

    /**
     * 检查是否有子部门
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * 检查是否有成员
     */
    public function hasMembers(): bool
    {
        return $this->members()->exists();
    }

    /**
     * 获取成员数量
     */
    public function getMembersCount(): int
    {
        return $this->members()->count();
    }

    /**
     * 获取所有成员数量（包含子部门）
     */
    public function getAllMembersCount(): int
    {
        return $this->getAllMembers()->count();
    }

    /**
     * 移动部门
     */
    public function moveTo(int $newParentId): void
    {
        // 防止循环引用
        if ($newParentId == $this->id) {
            throw new \Exception('不能将部门移动到自身下');
        }

        if ($newParentId > 0) {
            $newParent = self::findOrFail($newParentId);

            // 检查新父级是否是当前部门的子孙
            $descendantIds = $this->getAllDepartmentIds();
            if (in_array($newParentId, $descendantIds)) {
                throw new \Exception('不能将部门移动到其子孙部门下');
            }
        }

        $this->parent_id = $newParentId;
        $this->save();
    }

    /**
     * 批量创建部门
     */
    public static function bulkCreate(array $departments): bool
    {
        foreach ($departments as $department) {
            self::create($department);
        }
        return true;
    }

    /**
     * 复制部门结构
     */
    public function copy(int $newParentId = 0): self
    {
        $newDepartment = $this->replicate();
        $newDepartment->parent_id = $newParentId;
        $newDepartment->title = $newDepartment->title . ' (副本)';
        $newDepartment->name = $newDepartment->name . '_copy_' . time();
        $newDepartment->save();

        // 复制子部门
        foreach ($this->children as $child) {
            $child->copy($newDepartment->id);
        }

        return $newDepartment;
    }
}
