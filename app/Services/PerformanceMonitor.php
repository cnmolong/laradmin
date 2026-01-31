<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services;

use App\Models\System\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

/**
 * API性能监控服务
 */
class PerformanceMonitor
{
    protected string $requestId;
    protected float $startTime;
    protected array $data = [];

    public function __construct()
    {
        $this->requestId = Str::uuid()->toString();
        $this->startTime = microtime(true);
    }

    /**
     * 开始监控
     *
     * @param string $action
     * @return self
     */
    public function start(string $action): self
    {
        $this->data['action'] = $action;
        $this->data['request_id'] = $this->requestId;
        $this->data['start_time'] = microtime(true);
        $this->data['memory_usage'] = memory_get_usage(true);
        $this->data['server_load'] = $this->getServerLoad();

        return $this;
    }

    /**
     * 记录数据库查询
     *
     * @param string $sql
     * @param float $duration
     * @return self
     */
    public function recordQuery(string $sql, float $duration): self
    {
        $this->data['queries'][] = [
            'sql' => $sql,
            'duration' => $duration,
        ];

        // 慢查询告警
        if ($duration > 1.0) {
            $this->alertSlowQuery($sql, $duration);
        }

        return $this;
    }

    /**
     * 记录缓存操作
     *
     * @param string $key
     * @param string $operation
     * @param bool $hit
     * @return self
     */
    public function recordCache(string $key, string $operation, bool $hit): self
    {
        $this->data['cache'][] = [
            'key' => $key,
            'operation' => $operation,
            'hit' => $hit,
        ];

        return $this;
    }

    /**
     * 记录外部API调用
     *
     * @param string $url
     * @param float $duration
     * @param int $statusCode
     * @return self
     */
    public function recordExternalApi(string $url, float $duration, int $statusCode): self
    {
        $this->data['external_apis'][] = [
            'url' => $url,
            'duration' => $duration,
            'status_code' => $statusCode,
        ];

        // 慢外部API调用告警
        if ($duration > 5.0) {
            $this->alertSlowExternalApi($url, $duration);
        }

        return $this;
    }

    /**
     * 记录错误
     *
     * @param \Throwable $exception
     * @return self
     */
    public function recordError(\Throwable $exception): self
    {
        $this->data['error'] = [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
        ];

        return $this;
    }

    /**
     * 结束监控并保存
     *
     * @param array $additionalData
     * @return array
     */
    public function stop(array $additionalData = []): array
    {
        $endTime = microtime(true);
        $duration = $endTime - $this->startTime;

        $this->data['end_time'] = $endTime;
        $this->data['duration'] = $duration;
        $this->data['memory_peak'] = memory_get_peak_usage(true);
        $this->data['memory_end'] = memory_get_usage(true);
        $this->data['memory_used'] = $this->data['memory_peak'] - $this->data['memory_usage'];
        $this->data = array_merge($this->data, $additionalData);

        // 保存到Redis
        $this->saveToRedis();

        // 性能告警
        $this->checkPerformanceAlerts($duration);

        return $this->data;
    }

    /**
     * 保存到Redis
     *
     * @return void
     */
    protected function saveToRedis(): void
    {
        $key = 'performance:' . date('Y-m-d-H') . ':' . $this->requestId;
        $value = json_encode($this->data);

        Redis::setex($key, 3600, $value); // 保存1小时

        // 添加到列表
        Redis::lpush('performance:requests', $key);
        Redis::ltrim('performance:requests', 0, 9999); // 只保留最近10000条
    }

    /**
     * 检查性能告警
     *
     * @param float $duration
     * @return void
     */
    protected function checkPerformanceAlerts(float $duration): void
    {
        // 慢响应告警
        if ($duration > 3.0) {
            $this->alertSlowResponse($duration);
        }

        // 内存泄漏检查
        $memoryUsed = $this->data['memory_used'] / 1024 / 1024; // MB
        if ($memoryUsed > 50) {
            $this->alertHighMemoryUsage($memoryUsed);
        }
    }

    /**
     * 慢响应告警
     *
     * @param float $duration
     * @return void
     */
    protected function alertSlowResponse(float $duration): void
    {
        Log::record(
            title: '性能告警',
            name: '慢响应',
            url: request()->fullUrl(),
            method: request()->method(),
            ip: request()->ip(),
            data: $this->data,
            userId: auth('admin')->id() ?? null,
            status: false,
            remark: "响应时间过长: {$duration}秒"
        );
    }

    /**
     * 慢查询告警
     *
     * @param string $sql
     * @param float $duration
     * @return void
     */
    protected function alertSlowQuery(string $sql, float $duration): void
    {
        Log::record(
            title: '性能告警',
            name: '慢查询',
            url: request()->fullUrl(),
            method: request()->method(),
            ip: request()->ip(),
            data: [
                'sql' => $sql,
                'duration' => $duration,
            ],
            userId: auth('admin')->id() ?? null,
            status: false,
            remark: "SQL查询时间过长: {$duration}秒"
        );
    }

    /**
     * 慢外部API调用告警
     *
     * @param string $url
     * @param float $duration
     * @return void
     */
    protected function alertSlowExternalApi(string $url, float $duration): void
    {
        Log::record(
            title: '性能告警',
            name: '慢外部API调用',
            url: request()->fullUrl(),
            method: request()->method(),
            ip: request()->ip(),
            data: [
                'api_url' => $url,
                'duration' => $duration,
            ],
            userId: auth('admin')->id() ?? null,
            status: false,
            remark: "外部API调用时间过长: {$duration}秒"
        );
    }

    /**
     * 高内存使用告警
     *
     * @param float $memoryMb
     * @return void
     */
    protected function alertHighMemoryUsage(float $memoryMb): void
    {
        Log::record(
            title: '性能告警',
            name: '高内存使用',
            url: request()->fullUrl(),
            method: request()->method(),
            ip: request()->ip(),
            data: [
                'memory_used' => $memoryMb,
            ],
            userId: auth('admin')->id() ?? null,
            status: false,
            remark: "内存使用过高: {$memoryMb}MB"
        );
    }

    /**
     * 获取服务器负载
     *
     * @return array
     */
    protected function getServerLoad(): array
    {
        $load = sys_getloadavg();
        return [
            'load_1m' => $load[0] ?? 0,
            'load_5m' => $load[1] ?? 0,
            'load_15m' => $load[2] ?? 0,
        ];
    }

    /**
     * 获取性能统计
     *
     * @param int $hours
     * @return array
     */
    public static function getStatistics(int $hours = 24): array
    {
        $keys = Redis::lrange('performance:requests', 0, -1);

        $totalRequests = 0;
        $totalDuration = 0;
        $maxDuration = 0;
        $slowRequests = 0;
        $errors = 0;
        $actions = [];
        $queries = [];

        foreach ($keys as $key) {
            // 检查是否在时间范围内
            $keyTime = strtotime(str_replace(['performance:', ':'], ['', ' '], $key));
            if (time() - $keyTime > $hours * 3600) {
                continue;
            }

            $data = json_decode(Redis::get($key), true);
            if (!$data) continue;

            $totalRequests++;
            $totalDuration += $data['duration'] ?? 0;
            $maxDuration = max($maxDuration, $data['duration'] ?? 0);

            if ($data['duration'] > 1.0) {
                $slowRequests++;
            }

            if (isset($data['error'])) {
                $errors++;
            }

            // 统计操作类型
            $action = $data['action'] ?? 'unknown';
            if (!isset($actions[$action])) {
                $actions[$action] = 0;
            }
            $actions[$action]++;

            // 统计查询数量
            if (isset($data['queries'])) {
                $queryCount = count($data['queries']);
                if (!isset($queries[$queryCount])) {
                    $queries[$queryCount] = 0;
                }
                $queries[$queryCount]++;
            }
        }

        return [
            'total_requests' => $totalRequests,
            'avg_duration' => $totalRequests > 0 ? round($totalDuration / $totalRequests, 3) : 0,
            'max_duration' => round($maxDuration, 3),
            'slow_requests' => $slowRequests,
            'slow_rate' => $totalRequests > 0 ? round($slowRequests / $totalRequests * 100, 2) : 0,
            'error_count' => $errors,
            'error_rate' => $totalRequests > 0 ? round($errors / $totalRequests * 100, 2) : 0,
            'by_action' => $actions,
            'by_query_count' => $queries,
        ];
    }

    /**
     * 获取慢查询列表
     *
     * @param int $limit
     * @return array
     */
    public static function getSlowQueries(int $limit = 50): array
    {
        $keys = Redis::lrange('performance:requests', 0, -1);
        $slowQueries = [];

        foreach ($keys as $key) {
            $data = json_decode(Redis::get($key), true);
            if (!$data) continue;

            if (isset($data['queries'])) {
                foreach ($data['queries'] as $query) {
                    if ($query['duration'] > 1.0) {
                        $slowQueries[] = [
                            'sql' => $query['sql'],
                            'duration' => $query['duration'],
                            'action' => $data['action'] ?? '',
                            'url' => $data['url'] ?? '',
                            'time' => $key,
                        ];
                    }
                }
            }
        }

        // 按持续时间排序
        usort($slowQueries, fn($a, $b) => $b['duration'] <=> $a['duration']);

        return array_slice($slowQueries, 0, $limit);
    }

    /**
     * 清理旧数据
     *
     * @param int $hours 保留小时数
     * @return int
     */
    public static function cleanup(int $hours = 48): int
    {
        $keys = Redis::lrange('performance:requests', 0, -1);
        $count = 0;

        foreach ($keys as $key) {
            // 检查是否超过保留时间
            $keyTime = strtotime(str_replace(['performance:', ':'], ['', ' '], $key));
            if (time() - $keyTime > $hours * 3600) {
                Redis::del($key);
                Redis::lrem('performance:requests', 0, $key);
                $count++;
            }
        }

        return $count;
    }

    /**
     * 导出性能报告
     *
     * @param int $hours
     * @return array
     */
    public static function exportReport(int $hours = 24): array
    {
        $statistics = self::getStatistics($hours);
        $slowQueries = self::getSlowQueries();

        return [
            'report_time' => date('Y-m-d H:i:s'),
            'period_hours' => $hours,
            'statistics' => $statistics,
            'slow_queries' => $slowQueries,
        ];
    }
}
