<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Log;
use App\Models\Auth\Admin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * 系统日志服务类
 */
class LogService
{
    /**
     * 获取日志列表
     *
     * @param array $filter 过滤条件
     * @param int $page 页码
     * @param int $pageSize 每页数量
     * @return array
     */
    public function getLogList(array $filter = [], int $page = 1, int $pageSize = 20): array
    {
        $query = Log::with(['user:uid,username,nickname,avatar']);

        if (isset($filter['user_id'])) {
            $query->where('user_id', $filter['user_id']);
        }

        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        if (isset($filter['title'])) {
            $query->where('title', 'like', '%' . $filter['title'] . '%');
        }

        if (isset($filter['keyword'])) {
            $query->where(function ($q) use ($filter) {
                $q->where('name', 'like', '%' . $filter['keyword'] . '%')
                  ->orWhere('url', 'like', '%' . $filter['keyword'] . '%')
                  ->orWhere('remark', 'like', '%' . $filter['keyword'] . '%');
            });
        }

        if (isset($filter['start_date'])) {
            $query->where('created_at', '>=', $filter['start_date']);
        }

        if (isset($filter['end_date'])) {
            $query->where('created_at', '<=', $filter['end_date']);
        }

        if (isset($filter['method'])) {
            $query->where('method', $filter['method']);
        }

        $query->orderBy('id', 'desc');

        $total = $query->count();
        $logs = $query->skip(($page - 1) * $pageSize)->take($pageSize)->get();

        return [
            'data' => $logs,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
            'total_pages' => ceil($total / $pageSize)
        ];
    }

    /**
     * 根据ID获取日志
     *
     * @param int $id
     * @return Log|null
     */
    public function getLogById(int $id): ?Log
    {
        return Log::with(['user:uid,username,nickname,avatar'])->find($id);
    }

    /**
     * 记录日志
     *
     * @param string $title
     * @param string $name
     * @param string $url
     * @param string $method
     * @param string $ip
     * @param array|null $data
     * @param int|null $userId
     * @param bool $status
     * @param string|null $remark
     * @param float|null $responseTime
     * @return Log
     */
    public function record(
        string $title,
        string $name,
        string $url,
        string $method,
        string $ip,
        ?array $data = null,
        ?int $userId = null,
        bool $status = true,
        ?string $remark = null,
        ?float $responseTime = null
    ): Log {
        return Log::create([
            'title' => $title,
            'name' => $name,
            'url' => $url,
            'method' => $method,
            'client_ip' => $ip,
            'user_id' => $userId,
            'data' => $data,
            'status' => $status ? 1 : 0,
            'remark' => $remark,
            'user_agent' => request()->userAgent() ?? '',
            'response_time' => $responseTime,
        ]);
    }

    /**
     * 记录操作日志
     *
     * @param string $title
     * @param string $url
     * @param string $method
     * @param array|null $data
     * @param bool $status
     * @param string|null $remark
     * @return Log
     */
    public function recordOperation(
        string $title,
        string $url,
        string $method = 'GET',
        ?array $data = null,
        bool $status = true,
        ?string $remark = null
    ): Log {
        return $this->record(
            title: '操作日志',
            name: $title,
            url: $url,
            method: $method,
            ip: request()->ip(),
            data: $data,
            userId: auth('admin')->id() ?? null,
            status: $status,
            remark: $remark,
            responseTime: defined('LARAVEL_START') ? microtime(true) - LARAVEL_START : null
        );
    }

    /**
     * 记录登录日志
     *
     * @param int $userId
     * @param string $username
     * @param bool $status
     * @param string|null $remark
     * @return Log
     */
    public function recordLogin(
        int $userId,
        string $username,
        bool $status = true,
        ?string $remark = null
    ): Log {
        return $this->record(
            title: '登录日志',
            name: $username,
            url: request()->path(),
            method: request()->method(),
            ip: request()->ip(),
            data: null,
            userId: $userId,
            status: $status,
            remark: $remark,
            responseTime: null
        );
    }

    /**
     * 记录异常日志
     *
     * @param string $title
     * @param \Throwable $exception
     * @return Log
     */
    public function recordException(string $title, \Throwable $exception): Log
    {
        return $this->record(
            title: '异常日志',
            name: $title,
            url: request()->path(),
            method: request()->method(),
            ip: request()->ip(),
            data: [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ],
            userId: auth('admin')->id() ?? null,
            status: false,
            remark: $exception->getMessage()
        );
    }

    /**
     * 获取用户日志
     *
     * @param int $userId
     * @param int $limit
     * @return Collection
     */
    public function getUserLogs(int $userId, int $limit = 50): Collection
    {
        return Log::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取失败日志
     *
     * @param int $limit
     * @return Collection
     */
    public function getFailedLogs(int $limit = 50): Collection
    {
        return Log::where('status', 0)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取慢查询日志
     *
     * @param float $threshold
     * @param int $limit
     * @return Collection
     */
    public function getSlowLogs(float $threshold = 1.0, int $limit = 50): Collection
    {
        return Log::where('response_time', '>', $threshold)
            ->whereNotNull('response_time')
            ->orderBy('response_time', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取日志统计信息
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getStatistics(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Log::query();

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $total = (clone $query)->count();
        $success = (clone $query)->where('status', 1)->count();
        $failed = (clone $query)->where('status', 0)->count();

        // 按类型统计
        $byType = (clone $query)
            ->selectRaw('title, COUNT(*) as count')
            ->groupBy('title')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // 按用户统计
        $byUser = (clone $query)
            ->selectRaw('user_id, COUNT(*) as count')
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // 批量加载用户信息
        $userIds = $byUser->pluck('user_id')->toArray();
        $users = Admin::whereIn('uid', $userIds)->get()->keyBy('uid');

        $byUser = $byUser->map(function ($item) use ($users) {
            $user = $users->get($item->user_id);
            $item->user = $user ? [
                'uid' => $user->uid,
                'username' => $user->username,
                'nickname' => $user->nickname,
            ] : null;
            return $item;
        });

        // 按IP统计
        $byIp = (clone $query)
            ->selectRaw('client_ip, COUNT(*) as count')
            ->groupBy('client_ip')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // 平均响应时间
        $avgResponseTime = (clone $query)
            ->whereNotNull('response_time')
            ->avg('response_time');

        return [
            'total' => $total,
            'success' => $success,
            'failed' => $failed,
            'success_rate' => $total > 0 ? round($success / $total * 100, 2) : 0,
            'by_type' => $byType,
            'by_user' => $byUser,
            'by_ip' => $byIp,
            'avg_response_time' => round($avgResponseTime ?? 0, 3),
        ];
    }

    /**
     * 清理旧日志
     *
     * @param int $days 保留天数
     * @return int
     */
    public function clearOldLogs(int $days = 30): int
    {
        $date = now()->subDays($days)->toDateTimeString();
        return Log::where('created_at', '<', $date)->delete();
    }

    /**
     * 批量删除日志
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteLogs(array $ids): int
    {
        return Log::whereIn('id', $ids)->delete();
    }

    /**
     * 清空所有日志
     *
     * @return bool
     */
    public function clearAllLogs(): bool
    {
        return Log::truncate() !== false;
    }

    /**
     * 获取最近的操作日志
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecentLogs(int $limit = 10): Collection
    {
        return Log::with('user:uid,username,nickname,avatar')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 导出日志数据
     *
     * @param array $ids
     * @return Collection
     */
    public function exportLogs(array $ids = []): Collection
    {
        $query = Log::with('user:uid,username,nickname');

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        return $query->orderBy('id', 'desc')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'title' => $log->title,
                    'name' => $log->name,
                    'url' => $log->url,
                    'method' => $log->method,
                    'client_ip' => $log->client_ip,
                    'user' => $log->user ? $log->user->username : '',
                    'status' => $log->status == 1 ? '成功' : '失败',
                    'remark' => $log->remark,
                    'response_time' => $log->response_time ? round($log->response_time, 3) . 's' : '',
                    'created_at' => $log->created_at,
                ];
            });
    }

    /**
     * 搜索日志
     *
     * @param string $keyword
     * @param int $limit
     * @return Collection
     */
    public function searchLogs(string $keyword, int $limit = 10): Collection
    {
        return Log::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('name', 'like', '%' . $keyword . '%')
            ->orWhere('url', 'like', '%' . $keyword . '%')
            ->orWhere('remark', 'like', '%' . $keyword . '%')
            ->with('user:uid,username,nickname')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取日志趋势（按日期统计）
     *
     * @param int $days 统计天数
     * @return array
     */
    public function getLogTrend(int $days = 7): array
    {
        $startDate = now()->subDays($days - 1)->startOfDay();
        $endDate = now()->endOfDay();

        $logs = Log::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as success, SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as failed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $result = [];
        $currentDate = $startDate;

        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->toDateString();
            $dayLog = $logs->firstWhere('date', $dateStr);

            $result[] = [
                'date' => $dateStr,
                'count' => $dayLog ? $dayLog->count : 0,
                'success' => $dayLog ? $dayLog->success : 0,
                'failed' => $dayLog ? $dayLog->failed : 0,
            ];

            $currentDate->addDay();
        }

        return $result;
    }

    /**
     * 获取热力图数据（按小时统计）
     *
     * @param string|null $date 日期
     * @return array
     */
    public function getHeatmapData(?string $date = null): array
    {
        $date = $date ?? now()->toDateString();

        $logs = Log::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->whereDate('created_at', $date)
            ->groupBy('hour')
            ->orderBy('hour', 'asc')
            ->get()
            ->keyBy('hour');

        $result = [];
        for ($i = 0; $i < 24; $i++) {
            $result[] = [
                'hour' => $i,
                'count' => $logs->get($i) ? $logs->get($i)->count : 0,
            ];
        }

        return $result;
    }

    /**
     * 获取请求方法统计
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getMethodStatistics(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Log::query();

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->selectRaw('method, COUNT(*) as count')
            ->groupBy('method')
            ->orderBy('count', 'desc')
            ->get()
            ->toArray();
    }
}
