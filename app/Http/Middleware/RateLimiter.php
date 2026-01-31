<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

/**
 * API限流中间件
 */
class ApiRateLimiter
{
    protected \Illuminate\Cache\RateLimiter $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     * @param string|null $maxAttempts
     * @param string|null $decayMinutes
     * @return Response
     */
    public function handle(Request $request, Closure $next, ?string $maxAttempts = null, ?string $decayMinutes = null): Response
    {
        // 获取限流键
        $key = $this->resolveRequestSignature($request);

        // 获取限流配置
        $maxAttempts = $maxAttempts ?? $this->getMaxAttempts($request);
        $decayMinutes = $decayMinutes ?? $this->getDecayMinutes($request);

        // 检查是否超过限制
        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            return $this->buildResponse($key, $maxAttempts, $decayMinutes);
        }

        // 增加尝试次数
        $this->limiter->hit($key, $decayMinutes * 60);

        $response = $next($request);

        // 添加限流响应头
        return $this->addHeaders(
            $response,
            $maxAttempts,
            $this->calculateRemainingAttempts($key, $maxAttempts),
            $this->limiter->availableIn($key)
        );
    }

    /**
     * 解析请求签名作为限流键
     *
     * @param Request $request
     * @return string
     */
    protected function resolveRequestSignature(Request $request): string
    {
        // 优先使用用户ID
        if (auth('admin')->check()) {
            return sha1($request->ip() . '|' . auth('admin')->id() . '|' . $request->route()->getName());
        }

        // 其次使用IP地址
        return sha1($request->ip() . '|' . $request->path());
    }

    /**
     * 获取最大尝试次数
     *
     * @param Request $request
     * @return int
     */
    protected function getMaxAttempts(Request $request): int
    {
        // 根据路由获取不同的限流配置
        $routeName = $request->route() ? $request->route()->getName() : $request->path();

        return match(true) {
            str_contains($routeName, 'login') => 5,          // 登录接口：5次
            str_contains($routeName, 'upload') => 10,         // 上传接口：10次
            str_contains($routeName, 'export') => 3,          // 导出接口：3次
            str_contains($routeName, 'import') => 5,          // 导入接口：5次
            auth('admin')->check() => 100,                    // 登录用户：100次
            default => 30,                                    // 未登录用户：30次
        };
    }

    /**
     * 获取衰减时间（分钟）
     *
     * @param Request $request
     * @return int
     */
    protected function getDecayMinutes(Request $request): int
    {
        $routeName = $request->route() ? $request->route()->getName() : $request->path();

        return match(true) {
            str_contains($routeName, 'login') => 15,         // 登录接口：15分钟
            str_contains($routeName, 'upload') => 60,         // 上传接口：60分钟
            str_contains($routeName, 'export') => 60,         // 导出接口：60分钟
            default => 1,                                       // 其他接口：1分钟
        };
    }

    /**
     * 构建限流响应
     *
     * @param string $key
     * @param int $maxAttempts
     * @param int $decayMinutes
     * @return Response
     */
    protected function buildResponse(string $key, int $maxAttempts, int $decayMinutes): Response
    {
        $seconds = $this->limiter->availableIn($key);

        return response()->json([
            'code' => 429,
            'message' => '请求过于频繁，请稍后再试',
            'data' => [
                'retry_after' => $seconds,
                'max_attempts' => $maxAttempts,
                'decay_minutes' => $decayMinutes,
            ],
        ], 429);
    }

    /**
     * 添加限流响应头
     *
     * @param Response $response
     * @param int $maxAttempts
     * @param int $remainingAttempts
     * @param int $retryAfter
     * @return Response
     */
    protected function addHeaders(Response $response, int $maxAttempts, int $remainingAttempts, int $retryAfter): Response
    {
        $response->headers->add([
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => $remainingAttempts,
            'X-RateLimit-Reset' => $retryAfter,
        ]);

        return $response;
    }

    /**
     * 计算剩余尝试次数
     *
     * @param string $key
     * @param int $maxAttempts
     * @return int
     */
    protected function calculateRemainingAttempts(string $key, int $maxAttempts): int
    {
        return max(0, $maxAttempts - $this->limiter->attempts($key));
    }

    /**
     * 检查是否需要跳过限流
     *
     * @param Request $request
     * @return bool
     */
    protected function shouldSkipRateLimiter(Request $request): bool
    {
        // 跳过的路由
        $skipRoutes = [
            'health',
            'metrics',
        ];

        $routeName = $request->route() ? $request->route()->getName() : '';

        foreach ($skipRoutes as $route) {
            if (str_contains($routeName, $route)) {
                return true;
            }
        }

        // 超级管理员不限制
        if (auth('admin')->check()) {
            $user = auth('admin')->user();
            if ($user && $user->uid == env('ADMIN_ID', 1)) {
                return true;
            }
        }

        return false;
    }

    /**
     * 白名单IP检查
     *
     * @param string $ip
     * @return bool
     */
    protected function isWhitelistedIp(string $ip): bool
    {
        $whitelist = env('RATE_LIMIT_WHITELIST', '');

        if (empty($whitelist)) {
            return false;
        }

        $ips = explode(',', $whitelist);
        return in_array($ip, $ips);
    }
}
