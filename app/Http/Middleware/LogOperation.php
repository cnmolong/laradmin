<?php

namespace App\Http\Middleware;

use App\Models\System\Log;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * 操作日志中间件
 */
class LogOperation
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        $endTime = microtime(true);
        $responseTime = $endTime - $startTime;

        // 只记录需要记录的路由
        if ($this->shouldLog($request)) {
            $this->logOperation($request, $response, $responseTime);
        }

        return $response;
    }

    /**
     * 判断是否需要记录日志
     *
     * @param Request $request
     * @return bool
     */
    protected function shouldLog(Request $request): bool
    {
        // 排除GET请求（只记录修改操作）
        if ($request->isMethod('GET')) {
            return false;
        }

        // 排除特定路由
        $excludeRoutes = [
            'login',
            'logout',
            'captcha',
            'upload',
        ];

        foreach ($excludeRoutes as $route) {
            if (str_contains($request->path(), $route)) {
                return false;
            }
        }

        return true;
    }

    /**
     * 记录操作日志
     *
     * @param Request $request
     * @param Response $response
     * @param float $responseTime
     * @return void
     */
    protected function logOperation(Request $request, Response $response, float $responseTime): void
    {
        try {
            $user = Auth::guard('admin')->user();

            if (!$user) {
                return;
            }

            // 获取路由名称
            $routeName = $request->route() ? $request->route()->getName() : $request->path();

            // 获取请求标题
            $title = $this->getOperationTitle($request, $routeName);

            // 记录日志
            Log::record(
                title: '操作日志',
                name: $title,
                url: $request->fullUrl(),
                method: $request->method(),
                ip: $request->ip(),
                data: $this->getRequestData($request),
                userId: $user->uid ?? null,
                status: $response->isSuccessful(),
                remark: null,
                responseTime: $responseTime
            );
        } catch (\Throwable $e) {
            // 记录日志失败不影响业务
            \Log::error('记录操作日志失败', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * 获取操作标题
     *
     * @param Request $request
     * @param string|null $routeName
     * @return string
     */
    protected function getOperationTitle(Request $request, ?string $routeName): string
    {
        $method = $request->method();

        // 尝试从路由获取
        if ($routeName) {
            return $routeName;
        }

        // 从路径获取
        $path = $request->path();
        $segments = explode('/', trim($path, '/'));

        if (count($segments) > 0) {
            return end($segments);
        }

        return $path;
    }

    /**
     * 获取请求数据
     *
     * @param Request $request
     * @return array|null
     */
    protected function getRequestData(Request $request): ?array
    {
        // 只记录POST、PUT、PATCH请求的数据
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            return null;
        }

        $data = $request->all();

        // 过滤敏感信息
        $sensitiveFields = [
            'password',
            'password_confirmation',
            'old_password',
            'new_password',
            'token',
            'api_key',
            'secret',
        ];

        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '******';
            }
        }

        // 限制数据大小
        if (strlen(json_encode($data)) > 10000) {
            return [
                '_note' => '数据过大，已截断',
                '_keys' => array_keys($data),
            ];
        }

        return $data;
    }
}
