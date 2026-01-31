# API 限流中间件使用指南

## 概述

ApiRateLimiter 中间件已成功应用到项目中，用于防止 API 接口被滥用，保护系统安全性和稳定性。

## 已配置的路由

### 后台管理路由 (routes/admin.php)

1. **登录接口** - `/admin/auth/login`
   - 限制: 5 次 / 15 分钟
   - 适用于防止暴力破解攻击

2. **认证相关路由** - `/admin/auth/*` (需要登录)
   - 限制: 100 次 / 1 分钟 (已登录用户)
   - 适用于已认证的用户操作

3. **系统管理路由** - `/admin/system/*` (需要登录)
   - 限制: 100 次 / 1 分钟 (已登录用户)
   - 包含所有系统管理功能

4. **文件上传接口** - `/admin/system/file/upload`
   - 限制: 10 次 / 60 分钟
   - 防止恶意文件上传

### API 路由 (routes/api.php)

- 所有 API 路由均已应用限流中间件
- 限制: 根据用户认证状态自动调整
  - 已登录用户: 100 次 / 1 分钟
  - 未登录用户: 30 次 / 1 分钟

## 限流规则

中间件根据不同的接口类型自动应用不同的限流策略：

| 接口类型 | 最大请求次数 | 时间窗口 | 说明 |
|---------|------------|---------|------|
| 登录接口 | 5 | 15 分钟 | 防止暴力破解 |
| 上传接口 | 10 | 60 分钟 | 防止资源滥用 |
| 导出接口 | 3 | 60 分钟 | 防止服务器过载 |
| 导入接口 | 5 | 60 分钟 | 防止数据攻击 |
| 已登录用户 | 100 | 1 分钟 | 正常业务操作 |
| 未登录用户 | 30 | 1 分钟 | 公开访问接口 |

## 响应格式

### 成功响应 (状态码 200)

当请求在限制范围内时，响应头会包含限流信息：

```
X-RateLimit-Limit: 100
X-RateLimit-Remaining: 99
X-RateLimit-Reset: 45
```

### 超限响应 (状态码 429)

当请求超过限制时，返回如下格式：

```json
{
  "code": 429,
  "message": "请求过于频繁，请稍后再试",
  "data": {
    "retry_after": 45,
    "max_attempts": 100,
    "decay_minutes": 1
  }
}
```

## 配置说明

### .env 配置

在 `.env` 文件中可以配置以下选项：

```bash
# IP 白名单（多个 IP 用逗号分隔，白名单 IP 不受限流限制）
RATE_LIMIT_WHITELIST=127.0.0.1,192.168.1.100

# 超级管理员 ID（超级管理员不受限流限制）
ADMIN_ID=1
```

### 中间件参数

在路由中应用中间件时，可以传递两个参数：

```php
Route::post('/upload', 'upload')->middleware(['api.rate.limiter:10,60']);
```

- 第一个参数: 最大请求次数
- 第二个参数: 时间窗口（分钟）

如果不传参数，将使用中间件的默认配置。

## 限流键生成策略

中间件使用以下优先级生成限流键：

1. **已登录用户**: 使用 `IP + 用户ID + 路由名称` 组合
2. **未登录用户**: 使用 `IP + 路由路径` 组合

这样可以确保：
- 不同用户的请求互不影响
- 同一用户的不同接口分别计数

## 跳过限流的情况

以下情况会自动跳过限流检查：

1. **超级管理员**: 用户 ID 等于 `ADMIN_ID` 配置值
2. **白名单 IP**: IP 地址在 `RATE_LIMIT_WHITELIST` 配置中
3. **特殊路由**: 如 health、metrics 等健康检查路由

## 如何自定义限流规则

### 修改默认规则

编辑 `app/Http/Middleware/ApiRateLimiter.php` 文件中的 `getMaxAttempts()` 和 `getDecayMinutes()` 方法：

```php
protected function getMaxAttempts(Request $request): int
{
    $routeName = $request->route() ? $request->route()->getName() : $request->path();

    return match(true) {
        str_contains($routeName, 'custom-route') => 20,  // 自定义路由
        default => 100,
    };
}
```

### 为特定路由配置

在路由文件中为特定路由指定限流参数：

```php
Route::post('/api/custom', 'CustomController@index')
    ->middleware(['api.rate.limiter:50,30']);  // 50次/30分钟
```

## 测试限流功能

### 使用 Postman/cURL 测试

1. 连续多次请求同一接口
2. 观察响应头中的 `X-RateLimit-Remaining` 值递减
3. 当达到限制时，返回 429 状态码

### 示例 cURL 命令

```bash
# 测试登录接口限流
curl -X POST http://localhost/admin/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"password"}' \
  -i

# 查看响应头
curl -I http://localhost/admin/auth/user
```

## 故障排除

### 问题: 限流不生效

**解决方案:**
1. 确保中间件已正确注册在 `bootstrap/app.php` 中
2. 检查路由配置是否应用了中间件
3. 清除路由缓存: `php artisan route:clear`
4. 检查 Redis 连接是否正常

### 问题: 超级管理员仍被限制

**解决方案:**
1. 检查 `.env` 文件中的 `ADMIN_ID` 配置是否正确
2. 确认用户模型的 `uid` 字段值是否匹配
3. 清除配置缓存: `php artisan config:clear`

### 问题: 白名单 IP 不生效

**解决方案:**
1. 检查 `RATE_LIMIT_WHITELIST` 配置格式是否正确
2. 确认请求的 IP 地址是否在白名单中
3. 清除配置缓存: `php artisan config:clear`

## 生产环境建议

1. **使用 Redis 作为缓存驱动**
   ```bash
   CACHE_DRIVER=redis
   ```

2. **配置合理的白名单**
   - 将内部服务器 IP 加入白名单
   - 将测试环境 IP 加入白名单

3. **监控限流日志**
   - 关注频繁触发限流的 IP
   - 分析是否存在攻击行为

4. **定期调整限流阈值**
   - 根据实际流量情况调整
   - 高峰期可以适当放宽限制

## 注意事项

1. 限流中间件依赖于 Laravel 缓存系统，确保缓存驱动配置正确
2. 建议使用 Redis 作为缓存驱动以获得最佳性能
3. 清除缓存可能会重置限流计数
4. 分布式环境下，确保使用共享的缓存服务（如 Redis）

## 版本历史

- **v1.0.0** (2025-01-31)
  - 初始版本
  - 基础限流功能
  - 支持 IP 白名单
  - 支持超级管理员豁免
