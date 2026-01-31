<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('system_crontabs', function (Blueprint $table) {
            // 添加 type 字段（如果不存在）
            if (!Schema::hasColumn('system_crontabs', 'type')) {
                $table->string('type')->default('command')->after('id')->comment('任务类型 command/url/job');
            }

            // 添加 remark 字段（如果不存在）
            if (!Schema::hasColumn('system_crontabs', 'remark')) {
                $table->text('remark')->nullable()->after('command')->comment('任务备注');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('system_crontabs', function (Blueprint $table) {
            if (Schema::hasColumn('system_crontabs', 'remark')) {
                $table->dropColumn('remark');
            }
            if (Schema::hasColumn('system_crontabs', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
