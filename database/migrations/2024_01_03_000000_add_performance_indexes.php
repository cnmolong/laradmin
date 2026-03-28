<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auth_user', function (Blueprint $table) {
            $table->index('email', 'idx_auth_user_email');
            $table->index('phone', 'idx_auth_user_phone');
            $table->index('last_login_at', 'idx_auth_user_last_login_at');
            $table->index(['status', 'department_id'], 'idx_auth_user_status_department');
            $table->index('created_at', 'idx_auth_user_created_at');
        });

        Schema::table('auth_department', function (Blueprint $table) {
            $table->index(['parent_id', 'status'], 'idx_auth_department_parent_status');
            $table->index('sort', 'idx_auth_department_sort');
        });

        Schema::table('auth_role', function (Blueprint $table) {
            $table->index(['status', 'sort'], 'idx_auth_role_status_sort');
        });

        Schema::table('auth_permission', function (Blueprint $table) {
            $table->index(['parent_id', 'status', 'sort'], 'idx_auth_permission_parent_status_sort');
            $table->index(['type', 'status'], 'idx_auth_permission_type_status');
        });

        Schema::table('auth_user_role', function (Blueprint $table) {
            $table->index('role_id', 'idx_auth_user_role_role');
        });

        Schema::table('auth_role_permission', function (Blueprint $table) {
            $table->index('permission_id', 'idx_auth_role_permission_permission');
        });
    }

    public function down(): void
    {
        Schema::table('auth_user', function (Blueprint $table) {
            $table->dropIndex('idx_auth_user_email');
            $table->dropIndex('idx_auth_user_phone');
            $table->dropIndex('idx_auth_user_last_login_at');
            $table->dropIndex('idx_auth_user_status_department');
            $table->dropIndex('idx_auth_user_created_at');
        });

        Schema::table('auth_department', function (Blueprint $table) {
            $table->dropIndex('idx_auth_department_parent_status');
            $table->dropIndex('idx_auth_department_sort');
        });

        Schema::table('auth_role', function (Blueprint $table) {
            $table->dropIndex('idx_auth_role_status_sort');
        });

        Schema::table('auth_permission', function (Blueprint $table) {
            $table->dropIndex('idx_auth_permission_parent_status_sort');
            $table->dropIndex('idx_auth_permission_type_status');
        });

        Schema::table('auth_user_role', function (Blueprint $table) {
            $table->dropIndex('idx_auth_user_role_role');
        });

        Schema::table('auth_role_permission', function (Blueprint $table) {
            $table->dropIndex('idx_auth_role_permission_permission');
        });
    }
};
