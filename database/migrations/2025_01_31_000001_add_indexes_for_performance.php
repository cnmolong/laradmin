<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Auth Admins 表索引
        Schema::table('auth_admins', function (Blueprint $table) {
            // 用户名索引（用于登录查询）
            $table->index('username', 'idx_username');

            // 邮箱索引（用于登录和搜索）
            $table->index('email', 'idx_email');

            // 手机号索引（用于登录和搜索）
            $table->index('mobile', 'idx_mobile');

            // 部门ID索引（用于部门成员查询）
            $table->index('department_id', 'idx_department_id');

            // 状态索引（用于筛选）
            $table->index('status', 'idx_status');

            // 创建时间索引（用于排序和统计）
            $table->index('created_at', 'idx_created_at');

            // 最后登录时间索引（用于活跃用户统计）
            $table->index('last_login_at', 'idx_last_login_at');

            // 复合索引：状态 + 创建时间（常用查询组合）
            $table->index(['status', 'created_at'], 'idx_status_created_at');
        });

        // Auth Roles 表索引
        Schema::table('auth_roles', function (Blueprint $table) {
            // 名称索引（用于查找）
            $table->index('name', 'idx_name');

            // 标题索引（用于搜索）
            $table->index('title', 'idx_title');

            // 状态索引（用于筛选）
            $table->index('status', 'idx_status');
        });

        // Auth Permissions 表索引
        Schema::table('auth_permissions', function (Blueprint $table) {
            // 名称索引（用于查找）
            $table->index('name', 'idx_name');

            // 路径索引（用于路由匹配）
            $table->index('path', 'idx_path');

            // 类型索引（用于筛选）
            $table->index('type', 'idx_type');

            // 父级ID索引（用于树形结构查询）
            $table->index('parent_id', 'idx_parent_id');

            // 状态索引（用于筛选）
            $table->index('status', 'idx_status');

            // 排序索引（用于排序）
            $table->index('sort', 'idx_sort');

            // 复合索引：类型 + 状态 + 排序（常用菜单查询）
            $table->index(['type', 'status', 'sort'], 'idx_type_status_sort');
        });

        // Auth Departments 表索引
        Schema::table('auth_departments', function (Blueprint $table) {
            // 名称索引（用于查找）
            $table->index('name', 'idx_name');

            // 标题索引（用于搜索）
            $table->index('title', 'idx_title');

            // 父级ID索引（用于树形结构查询）
            $table->index('parent_id', 'idx_parent_id');

            // 状态索引（用于筛选）
            $table->index('status', 'idx_status');

            // 排序索引（用于排序）
            $table->index('sort', 'idx_sort');

            // 复合索引：状态 + 排序（常用查询组合）
            $table->index(['status', 'sort'], 'idx_status_sort');
        });

        // System Logs 表索引
        Schema::table('system_logs', function (Blueprint $table) {
            // 用户ID索引（用于用户日志查询）
            $table->index('user_id', 'idx_user_id');

            // 标题索引（用于搜索）
            $table->index('title', 'idx_title');

            // 名称索引（用于搜索）
            $table->index('name', 'idx_name');

            // URL索引（用于查询）
            $table->index('url', 'idx_url');

            // IP地址索引（用于IP统计）
            $table->index('client_ip', 'idx_client_ip');

            // 状态索引（用于筛选）
            $table->index('status', 'idx_status');

            // 响应时间索引（用于慢查询）
            $table->index('response_time', 'idx_response_time');

            // 创建时间索引（用于时间范围查询）
            $table->index('created_at', 'idx_created_at');

            // 复合索引：用户ID + 创建时间（用户日志查询）
            $table->index(['user_id', 'created_at'], 'idx_user_created_at');

            // 复合索引：状态 + 创建时间（日志筛选）
            $table->index(['status', 'created_at'], 'idx_status_created_at');

            // 复合索引：响应时间 + 创建时间（慢查询分析）
            $table->index(['response_time', 'created_at'], 'idx_response_created_at');
        });

        // System Configs 表索引
        Schema::table('system_configs', function (Blueprint $table) {
            // 名称索引（用于查找，必须唯一）
            $table->unique('name', 'uniq_name');

            // 分组索引（用于分组查询）
            $table->index('group', 'idx_group');

            // 状态索引（用于筛选）
            $table->index('status', 'idx_status');

            // 排序索引（用于排序）
            $table->index('sort', 'idx_sort');

            // 复合索引：分组 + 状态 + 排序（常用查询组合）
            $table->index(['group', 'status', 'sort'], 'idx_group_status_sort');
        });

        // Auth Admins Roles 中间表索引
        Schema::table('auth_admins_roles', function (Blueprint $table) {
            // 用户ID索引
            $table->index('admin_uid', 'idx_admin_uid');

            // 角色ID索引
            $table->index('role_id', 'idx_role_id');

            // 唯一索引：用户 + 角色（防止重复）
            $table->unique(['admin_uid', 'role_id'], 'uniq_admin_role');
        });

        // Auth Roles Permissions 中间表索引
        Schema::table('auth_roles_permissions', function (Blueprint $table) {
            // 角色ID索引
            $table->index('role_id', 'idx_role_id');

            // 权限ID索引
            $table->index('permission_id', 'idx_permission_id');

            // 唯一索引：角色 + 权限（防止重复）
            $table->unique(['role_id', 'permission_id'], 'uniq_role_permission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 删除 Auth Admins 表索引
        Schema::table('auth_admins', function (Blueprint $table) {
            $table->dropIndex('idx_username');
            $table->dropIndex('idx_email');
            $table->dropIndex('idx_mobile');
            $table->dropIndex('idx_department_id');
            $table->dropIndex('idx_status');
            $table->dropIndex('idx_created_at');
            $table->dropIndex('idx_last_login_at');
            $table->dropIndex('idx_status_created_at');
        });

        // 删除 Auth Roles 表索引
        Schema::table('auth_roles', function (Blueprint $table) {
            $table->dropIndex('idx_name');
            $table->dropIndex('idx_title');
            $table->dropIndex('idx_status');
        });

        // 删除 Auth Permissions 表索引
        Schema::table('auth_permissions', function (Blueprint $table) {
            $table->dropIndex('idx_name');
            $table->dropIndex('idx_path');
            $table->dropIndex('idx_type');
            $table->dropIndex('idx_parent_id');
            $table->dropIndex('idx_status');
            $table->dropIndex('idx_sort');
            $table->dropIndex('idx_type_status_sort');
        });

        // 删除 Auth Departments 表索引
        Schema::table('auth_departments', function (Blueprint $table) {
            $table->dropIndex('idx_name');
            $table->dropIndex('idx_title');
            $table->dropIndex('idx_parent_id');
            $table->dropIndex('idx_status');
            $table->dropIndex('idx_sort');
            $table->dropIndex('idx_status_sort');
        });

        // 删除 System Logs 表索引
        Schema::table('system_logs', function (Blueprint $table) {
            $table->dropIndex('idx_user_id');
            $table->dropIndex('idx_title');
            $table->dropIndex('idx_name');
            $table->dropIndex('idx_url');
            $table->dropIndex('idx_client_ip');
            $table->dropIndex('idx_status');
            $table->dropIndex('idx_response_time');
            $table->dropIndex('idx_created_at');
            $table->dropIndex('idx_user_created_at');
            $table->dropIndex('idx_status_created_at');
            $table->dropIndex('idx_response_created_at');
        });

        // 删除 System Configs 表索引
        Schema::table('system_configs', function (Blueprint $table) {
            $table->dropUnique('uniq_name');
            $table->dropIndex('idx_group');
            $table->dropIndex('idx_status');
            $table->dropIndex('idx_sort');
            $table->dropIndex('idx_group_status_sort');
        });

        // 删除 Auth Admins Roles 中间表索引
        Schema::table('auth_admins_roles', function (Blueprint $table) {
            $table->dropIndex('idx_admin_uid');
            $table->dropIndex('idx_role_id');
            $table->dropUnique('uniq_admin_role');
        });

        // 删除 Auth Roles Permissions 中间表索引
        Schema::table('auth_roles_permissions', function (Blueprint $table) {
            $table->dropIndex('idx_role_id');
            $table->dropIndex('idx_permission_id');
            $table->dropUnique('uniq_role_permission');
        });
    }
};
