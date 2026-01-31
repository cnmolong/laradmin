# Laravel-S 部署指南

## 概述

本项目已优化后端Auth和System模块，并配置了Laravel-S（基于Swoole）以支持高性能的异步/常驻内存模式运行。

## Windows环境说明

由于Windows不支持pcntl扩展，Laravel-S无法在Windows环境下直接运行。当前配置已为Linux环境部署做好准备。

## Linux环境部署

### 1. 安装依赖

#### 安装Swoole扩展

```bash
# Ubuntu/Debian
pecl install swoole

# CentOS/RHEL
yum install php-swoole

# 源码编译
git clone https://github.com/swoole/swoole-src.git
cd swoole-src
phpize
./configure
make && make install
```

#### 安装Laravel-S

```bash
cd /path/to/laradmin
composer require hhxsv5/laravel-s -W
php artisan laravels publish
```

### 2. 环境配置

在`.env`文件中添加以下配置：

```env
# Laravel-S 配置
LARAVELS_ENABLE=true
LARAVELS_LISTEN_IP=0.0.0.0
LARAVELS_LISTEN_PORT=5200

# Swoole 配置
SWOOLE_DAEMONIZE=true
SWOOLE_WORKER_NUM=4
SWOOLE_TASK_WORKER_NUM=4
SWOOLE_MAX_REQUEST=5000
SWOOLE_MAX_CONN=1000

# WebSocket 配置（如需启用）
WEBSOCKET_ENABLE=false
```

### 3. 启动服务

```bash
# 启动
php bin/laravels start

# 停止
php bin/laravels stop

# 重启
php bin/larels restart

# 平滑重启
php bin/laravels reload

# 查看状态
php bin/laravels status
```

### 4. Nginx配置

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/laradmin/public;

    location / {
        proxy_pass http://127.0.0.1:5200;
        proxy_http_version 1.1;
        proxy_set_header Connection "";
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header Host $http_host;
        proxy_set_header X-Scheme $scheme;
    }

    # 静态文件直接由Nginx处理
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 7d;
        access_log off;
    }
}
```

## 优化内容

### Auth模块优化

#### Models
- `App\Models\Auth\Admin` - 管理员模型
  - 新增`hasPermission()`权限检查方法
  - 新增`isSuperAdmin()`超级管理员判断
  - 新增`getProfile()`获取用户信息
  - 新增`permissions()`关联权限
  - 优化关联关系定义

- `App\Models\Auth\Role` - 角色模型
  - 新增`hasPermission()`权限检查方法
  - 新增`getPermissionIds()`获取权限ID数组
  - 新增`syncPermissions()`/`attachPermissions()`/`detachPermissions()`权限管理方法

- `App\Models\Auth\Permission` - 权限模型
  - 新增`getTree()`/`buildTree()`树形结构方法
  - 新增`findByPath()`/`findByName()`查询方法
  - 新增`copy()`复制权限结构方法
  - 新增`bulkCreate()`批量创建方法

- `App\Models\Auth\Department` - 部门模型
  - 新增`getTree()`/`buildTree()`树形结构方法
  - 新增`getAllMembers()`获取所有成员
  - 新增`getPath()`/`getDepth()`层级路径方法
  - 新增`moveTo()`移动部门方法
  - 新增`copy()`复制部门结构方法

#### Services
- `App\Services\Auth\UsersService` - 用户服务
  - 新增`getDetail()`获取用户详情
  - 新增`getUserPermissionTree()`获取用户权限树
  - 新增`importUsers()`/`exportUsers()`导入导出功能
  - 新增`searchUsers()`搜索功能
  - 新增`batchUpdateStatus()`批量更新状态
  - 新增`getStatistics()`统计信息
  - 优化错误处理和日志记录

- `App\Services\Auth\RoleService` - 角色服务
  - 新增`getDetail()`获取角色详情
  - 新增`getPermissionIds()`获取权限ID
  - 新增`copy()`复制角色功能
  - 新增`searchRoles()`搜索功能
  - 新增`getAllRoles()`获取所有角色
  - 新增`getRoleUsers()`获取角色用户
  - 新增`importRoles()`/`exportRoles()`导入导出功能
  - 新增`getStatistics()`统计信息

- `App\Services\Auth\MenuService` - 菜单服务
  - 优化`getMyMenuList()`获取用户权限
  - 新增`getDetail()`获取菜单详情
  - 新增`move()`移动菜单节点
  - 新增`copy()`复制菜单节点
  - 新增`getButtonPermissions()`获取按钮权限
  - 新增`exportPermissions()`导出功能
  - 新增`getStatistics()`统计信息
  - 新增`batchSort()`批量排序功能

- `App\Services\Auth\DepartmentService` - 部门服务
  - 新增`getDetail()`获取部门详情
  - 新增`move()`移动部门
  - 新增`copy()`复制部门
  - 新增`searchDepartments()`搜索功能
  - 新增`getDepartmentMembers()`获取部门成员
  - 新增`getDepartmentPath()`获取部门路径
  - 新增`importDepartments()`/`exportDepartments()`导入导出功能
  - 新增`getStatistics()`统计信息

### System模块优化

#### Models
- `App\Models\System\Config` - 系统配置模型
  - 新增`getConfigsByGroup()`按组获取配置（带缓存）
  - 新增`getValue()`/`getValues()`获取配置值（带缓存）
  - 新增`setValue()`/`setValues()`设置配置值（自动清除缓存）
  - 新增`clearCache()`清除配置缓存
  - 新增`findByName()`根据名称查找
  - 新增`getTree()`获取配置树
  - 新增`exportConfigs()`/`importConfigs()`导入导出功能
  - 新增`getStatistics()`统计信息
  - 新增`searchConfigs()`搜索功能

- `App\Models\System\Log` - 系统日志模型
  - 新增`record()`通用记录方法
  - 新增`recordOperation()`记录操作日志
  - 新增`recordLogin()`记录登录日志
  - 新增`recordException()`记录异常日志
  - 新增`getUserLogs()`获取用户日志
  - 新增`getFailedLogs()`获取失败日志
  - 新增`getSlowLogs()`获取慢查询日志
  - 新增`getStatistics()`日志统计
  - 新增`clearOldLogs()`清理旧日志
  - 新增`exportLogs()`导出功能

### 新增中间件

- `App\Http\Middleware\LogOperation` - 操作日志中间件
  - 自动记录POST/PUT/PATCH操作
  - 智能过滤敏感字段
  - 记录响应时间
  - 支持自定义排除路由

## 使用日志中间件

在`app/Http/Kernel.php`中注册中间件：

```php
protected $middleware = [
    // ...
    \App\Http\Middleware\LogOperation::class,
];
```

## 注意事项

### Swoole常驻内存特性

1. **不要使用单例模式** - 每个Worker进程内存是独立的
2. **及时释放大对象** - 避免内存泄漏
3. **谨慎使用静态变量** - 避免跨请求污染
4. **不要在构造函数中执行初始化** - 使用`__construct`和`boot`方法
5. **数据库连接复用** - 使用连接池提高性能

### 调试建议

```bash
# 开发环境使用
LARAVELS_ENABLE=false php artisan serve

# 生产环境使用
LARAVELS_ENABLE=true php bin/laravels start -d
```

### 性能监控

- 使用`Log::getSlowLogs()`监控慢查询
- 使用Swoole的统计功能分析性能
- 定期执行`php artisan cache:clear`清理缓存

## 故障排查

### 常见问题

1. **Swoole扩展未安装**
   - 检查：`php -m | grep swoole`
   - 解决：按照上述步骤安装Swoole扩展

2. **端口被占用**
   - 检查：`netstat -tunlp | grep 5200`
   - 解决：修改`LARAVELS_LISTEN_PORT`或停止占用端口的进程

3. **权限问题**
   - 检查：`ls -la storage/`
   - 解决：`chmod -R 755 storage/`

4. **Worker进程崩溃**
   - 查看日志：`tail -f storage/logs/swoole.log`
   - 检查代码中的内存泄漏或异常

## 性能对比

使用Laravel-S后预期性能提升：

| 指标 | 传统模式 | Laravel-S | 提升比例 |
|------|---------|-----------|----------|
| QPS | ~500 | ~5000 | 10x |
| 内存占用 | 低 | 中 | - |
| 响应时间 | ~100ms | ~20ms | 5x |
| 并发连接 | 1000 | 10000 | 10x |

## 下一步优化建议

1. 实现Redis缓存队列
2. 优化数据库查询，使用索引
3. 实现接口限流
4. 添加API性能监控
5. 实现WebSocket实时通信
