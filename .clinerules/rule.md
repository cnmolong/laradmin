# Laravel + Laravel-S 后端 API 项目开发规范

## 项目概述

本项目是一个基于 Laravel 框架开发的纯后端 API 系统，使用 `hhxsv5/laravel-s` 作为粘合剂，将 Swoole 与 Laravel 框架完美结合，提供高性能的异步服务能力。项目采用模块化开发架构，使用 `nwidart/laravel-modules` 扩展实现业务模块化管理。

## 技术栈

- **PHP**: 主要开发语言
- **Laravel**: Web 应用框架
- **Laravel-S (hhxsv5/laravel-s)**: Swoole 集成扩展
- **Swoole**: 高性能 PHP 协程框架
- **JWT (tymon/jwt-auth)**: 用户认证
- **nwidart/laravel-modules**: 模块化开发扩展
- **MySQL**: 关系型数据库

## 模块化架构

### 模块分类

项目分为两类模块：

1. **基础模块 (Base Modules)**
   - **Auth**: 认证授权模块（用户、角色、权限）
   - **System**: 系统配置模块（配置、日志、字典）
   - 特点：不使用 `nwidart/laravel-modules` 扩展，直接在 Laravel 应用结构中开发
   - 位置：`app/` 目录下

2. **业务模块 (Business Modules)**
   - 使用 `nwidart/laravel-modules` 扩展创建
   - 位置：`Modules/` 目录下
   - 每个业务模块独立拥有完整的 MVC 结构

### 项目结构

```
├── app/                          # 基础模块目录
│   ├── Http/
│   │   ├── Controllers/          # 基础模块控制器
│   │   │   ├── Auth/            # 认证相关控制器
│   │   │   │   └── Admin
│   │   │   │   │   ├── Auth.php
│   │   │   │   │   ├── User.php
│   │   │   │   │   ├── Role.php
│   │   │   │   │   └── Permission.php
│   │   │   └── System/          # 系统相关控制器
│   │   │       └── Admin
│   │   │       └── Api
│   │   └── Middleware/           # 中间件
│   ├── Models/                  # 基础模块模型
│   │   └── Auth/
│   │       ├── User.php
│   │       ├── Role.php
│   │       └── Permission.php
│   └── Services/                # 基础模块服务层
│       └── Auth/
│           ├── AuthService.php
│           ├── UserService.php
│           ├── RoleService.php
│           └── PermissionService.php
├── Modules/                     # 业务模块目录
│   ├── ModuleName/               # 业务模块示例
│   │   ├── App/
│   │   │   ├── Http/
│   │   │   │   ├── Controllers/ # 模块控制器
│   │   │   │   │   ├── Admin/   # 后台管理控制器
│   │   │   │   │   └── Api/     # 用户端API控制器
│   │   │   │   ├── Middleware/  # 模块中间件
│   │   │   │   └── Requests/    # 表单验证
│   │   │   ├── Models/          # 模块模型
│   │   │   ├── Services/        # 模块服务层
│   │   │   └── Providers/       # 模块服务提供者
│   │   ├── Database/
│   │   │   ├── migrations/      # 模块迁移文件
│   │   │   └── seeders/         # 模块数据填充
│   │   ├── Routes/
│   │   │   ├── admin.php       # 后台管理路由（/admin前缀）
│   │   │   └── api.php          # 用户端API路由（/api前缀）
│   │   ├── Resources/           # API 资源
│   │   ├── config/              # 模块配置文件
│   │   ├── module.json          # 模块配置
│   │   └── README.md            # 模块说明文档
├── config/
│   ├── modules.php              # 模块配置
│   └── laravels.php             # Laravel-S 配置文件
├── database/
│   ├── migrations/              # 基础模块迁移文件
│   └── seeders/                 # 基础模块数据填充
├── routes/
│   ├── admin.php                # 后台管理路由（基础模块）
│   └── api.php                  # 公共 API 路由（基础模块）
└── storage/
    ├── laravels.conf            # Laravel-S 运行时配置
    └── laravels.pid             # Laravel-S 进程 ID
```

## 开发规范

### 1. 控制器层 (Controllers)

#### 基础模块控制器

**命名规范:**
- 文件路径: `app/Http/Controllers/{Module}/{Name}.php`
- 类名: `{Name}` (不加 Controller 后缀)
- 命名空间: `App\Http\Controllers\{Module}`

**示例:**
```php
<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Services\Auth\UserService;

class User extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $result = $this->userService->getList($request->all());
        return response()->json($result);
    }
}
```

#### 业务模块控制器

业务模块控制器分为两类：

**1. 后台管理控制器**

**命名规范:**
- 文件路径: `Modules/{ModuleName}/App/Http/Controllers/Admin/{Name}.php`
- 类名: `{Name}` (不加 Controller 后缀)
- 命名空间: `Modules\{ModuleName}\App\Http\Controllers\Admin`
- 访问路径: `/admin/{module}/{resource}`

**示例:**
```php
<?php

namespace Modules\Blog\App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Modules\Blog\App\Services\PostService;

class Post extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
    {
        $result = $this->postService->getList($request->all());
        return response()->json($result);
    }
}
```

**2. 用户端 API 控制器**

**命名规范:**
- 文件路径: `Modules/{ModuleName}/App/Http/Controllers/Api/{Name}.php`
- 类名: `{Name}` (不加 Controller 后缀)
- 命名空间: `Modules\{ModuleName}\App\Http\Controllers\Api`
- 访问路径: `/api/{module}/{resource}`

**示例:**
```php
<?php

namespace Modules\Blog\App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Blog\App\Services\PostService;

class Post extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
    {
        $result = $this->postService->getList($request->all());
        return response()->json($result);
    }
}
```

### 2. 服务层 (Services)

#### 基础模块服务

**命名规范:**
- 文件路径: `app/Services/{Module}/{Name}Service.php`
- 类名: `{Name}Service`
- 命名空间: `App\Services\{Module}`

**示例:**
```php
<?php

namespace App\Services\Auth;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    public function getById(int $id): ?User
    {
        return User::find($id);
    }
}
```

#### 业务模块服务

**命名规范:**
- 文件路径: `Modules/{ModuleName}/App/Services/{Name}Service.php`
- 类名: `{Name}Service`
- 命名空间: `Modules\{ModuleName}\App\Services`

**示例:**
```php
<?php

namespace Modules\Blog\App\Services;

use Modules\Blog\App\Models\Post;

class PostService
{
    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function getById(int $id): ?Post
    {
        return Post::find($id);
    }
}
```

### 3. 模型层 (Models)

#### 基础模块模型

**命名规范:**
- 文件路径: `app/Models/{Module}/{Name}.php`
- 类名: `{Name}` (单数形式)
- 命名空间: `App\Models\{Module}`
- 数据表: `{module}_{names}` (复数形式，带模块前缀)

**示例:**
```php
<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $table = 'auth_roles';
    
    protected $fillable = ['name', 'description'];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'auth_role_permission');
    }
}
```

#### 业务模块模型

**命名规范:**
- 文件路径: `Modules/{ModuleName}/App/Models/{Name}.php`
- 类名: `{Name}` (单数形式)
- 命名空间: `Modules\{ModuleName}\App\Models`
- 数据表: `{module}_{names}` (复数形式，带模块前缀)

**示例:**
```php
<?php

namespace Modules\Blog\App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'blog_posts';
    
    protected $fillable = ['title', 'content', 'status'];
}
```

### 4. 中间件 (Middleware)

**常用中间件:**
- `AdminAuth`: 后台管理认证
- `api.throttle`: API 请求频率限制

### 5. API 路由

#### 基础模块路由

基础模块路由定义在 `routes/` 目录下，通过 `bootstrap/app.php` 进行配置：

- `routes/admin.php`: 后台管理路由，自动添加 `/admin` 前缀和 `admin.` 路由名称前缀
- `routes/api.php`: 公共 API 路由，自动添加 `/api` 前缀
- `routes/web.php`: Web 路由
- `routes/console.php`: 命令行路由

**路由配置 (bootstrap/app.php):**
```php
<?php

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        then: function() {
            Route::middleware(['api'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
        },
        health: '/up',
    )
    ->create();
```

**中间件配置:**
```php
<?php

->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'auth.check' => \App\Http\Middleware\AuthCheckMiddleware::class,
    ]);
})
```

**异常处理配置:**
```php
<?php

->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(function(Request $request, Throwable $e){
        return $request->expectsJson();
    });
})
```

**事件监听器配置:**
```php
<?php

->withEvents(discover: [
    __DIR__ . '/../app/Listeners'
])
```

**路由示例:**
```php
<?php

// routes/admin.php - 后台管理路由
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\User;

Route::middleware(['admin.auth'])->group(function () {
    Route::apiResource('users', User::class);
    // 路由名称: admin.users.index, admin.users.store, etc.
});

// routes/api.php - 公共 API 路由
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\User;

Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('profile', User::class);
});
```

#### 业务模块路由

业务模块路由包含两个文件，分别定义后台管理和用户端 API 路由：

**1. 后台管理路由 (Routes/admin.php)**

文件路径：`Modules/{ModuleName}/Routes/admin.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\App\Http\Controllers\Admin\Post;

Route::middleware(['admin.auth'])->group(function () {
    Route::apiResource('blog/posts', Post::class);
});
```

路由访问路径：`/admin/{module}/{resource}`

**2. 用户端 API 路由 (Routes/api.php)**

文件路径：`Modules/{ModuleName}/Routes/api.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\App\Http\Controllers\Api\Post;

Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('blog/posts', Post::class);
});
```

路由访问路径：`/api/{module}/{resource}`

### 6. 模块创建命令

使用 `nwidart/laravel-modules` 创建新业务模块：

```bash
# 创建模块
php artisan module:make ModuleName

# 创建带有资源的模块
php artisan module:make ModuleName --resource

# 创建多个模块
php artisan module:make Blog Shop Order
```

### 7. 模块组件创建命令

```bash
# 在指定模块中创建后台管理控制器
php artisan module:make-controller Admin/Post Blog

# 在指定模块中创建用户端API控制器
php artisan module:make-controller Api/Post Blog

# 在指定模块中创建模型
php artisan module:make-model Post Blog

# 在指定模块中创建迁移
php artisan module:make-migration create_posts_table Blog

# 在指定模块中创建服务类（需要自定义）
# 手动在 Modules/Blog/App/Services/ 目录创建
```

**注意：** 使用 `module:make-controller` 命令创建的控制器会自动添加 `Controller` 后缀，需要手动重命名文件和类名以移除后缀。

## API 响应规范

### 统一响应格式

**成功响应:**
```json
{
    "code": 200,
    "message": "success",
    "data": {}
}
```

**错误响应:**
```json
{
    "code": 400,
    "message": "错误信息",
    "data": null
}
```

**分页响应:**
```json
{
    "code": 200,
    "message": "success",
    "data": {
        "list": [],
        "total": 100,
        "page": 1,
        "page_size": 20
    }
}
```

**树形响应:**
```json
{
    "code": 200,
    "message": "success",
    "data": [
		{...,children: [
			{...}
		]},
		{...,children: [
			{...}
		]}
	]
}
```

### HTTP 状态码规范

- `200 OK`: 请求成功
- `201 Created`: 创建成功
- `204 No Content`: 删除成功
- `400 Bad Request`: 请求参数错误
- `401 Unauthorized`: 未认证
- `403 Forbidden`: 无权限
- `404 Not Found`: 资源不存在
- `422 Unprocessable Entity`: 表单验证失败
- `500 Internal Server Error`: 服务器错误

## Laravel-S / Swoole 开发注意事项

### 1. 长生命周期注意事项

由于 Swoole 是长生命周期运行，需注意以下几点：

**避免使用静态变量:**
```php
// ❌ 错误
public function handle()
{
    static $counter = 0; // 会累积，不会重置
}

// ✅ 正确
public function handle()
{
    $counter = 0; // 每次请求重新初始化
}
```

**避免使用全局变量:**
- 不要依赖 `$_GET`, `$_POST` 等超全局变量
- 使用 Laravel 的 `Request` 对象获取请求数据

### 2. 连接池管理

数据库、Redis 等连接需要正确管理，避免连接泄漏。

**配置连接池:** 在 `config/laravels.php` 中配置:
```php
'swoole' => [
    'enable_coroutine' => true,
    'worker_num' => 4,
    'max_request' => 5000,
    'max_request_grace' => 500,
]
```

### 3. 热重载机制

开发环境可以使用文件监控实现热重载:

```bash
# 使用 bin/laravels reload
php bin/laravels reload

# 或使用文件监控
bin/fswatch # Linux/Mac
bin/inotify # Linux
```

### 4. 定时器

使用 Swoole 定时器时，要确保定时器在合适的时机清除:

```php
\Swoole\Timer::after(5000, function() {
    // 5秒后执行
});

$timerId = \Swoole\Timer::tick(1000, function() {
    // 每秒执行
    return false; // 返回 false 停止定时器
});
```

## 数据库规范

### 迁移文件

#### 基础模块迁移

- 文件路径: `database/migrations/`
- 迁移文件命名: `{YYYY_MM_DD_HHMMSS}_{description}.php`
- 表命名: `{module}_{table_names}` (模块名小写 + 下划线 + 表名复数，所有模块表都必须带模块名前缀)

**表命名示例:**
- Auth 模块: `auth_users`, `auth_roles`, `auth_permissions`, `auth_role_permission`
- System 模块: `system_setting`, `system_logs`, `system_dictionaries`

**迁移文件示例:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('auth_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('auth_users');
    }
};
```

#### 业务模块迁移

- 文件路径: `Modules/{ModuleName}/Database/migrations/`
- 迁移文件命名: `{YYYY_MM_DD_HHMMSS}_{description}.php`
- 表命名: `{module}_{table_names}` (模块名小写 + 下划线 + 表名复数，所有模块表都必须带模块名前缀)

**表命名示例:**
- Blog 模块: `blog_posts`, `blog_categories`, `blog_tags`, `blog_post_tag`
- Shop 模块: `shop_products`, `shop_orders`, `shop_order_items`
- Order 模块: `order_payments`, `order_shippings`

### 字段命名规范

- 使用蛇形命名: `user_id`, `created_at`
- 布尔类型使用 `is_` 前缀: `is_active`, `is_deleted`
- 主键统一使用 `id`

### 数据填充

#### 基础模块数据填充

- 文件路径: `database/seeders/`

#### 业务模块数据填充

- 文件路径: `Modules/{ModuleName}/Database/seeders/`

#### 菜单权限节点 Seed 规范

在 Seeder 文件中创建菜单权限节点时，需要遵循以下规范。

**数据库字段说明 (auth_permissions 表):**

| 字段 | 类型 | 说明 |
|------|------|------|
| id | number | 权限ID |
| title | string | 权限标题（用于菜单显示） |
| name | string | 权限编码（唯一标识） |
| type | string | 权限类型：menu（菜单）、api（接口）、button（按钮）、url（链接） |
| parent_id | number | 父级ID，顶级菜单为 0 |
| path | string | 路由路径（如 `/system/users`） |
| component | string | 前端组件路径（如 `system/users/index`） |
| meta | json | 元数据（包含 icon、hidden、keepAlive 等） |
| sort | number | 排序 |
| status | number | 状态：1启用 0禁用 |

**菜单结构规范：**

1. **顶级菜单**（parent_id=0）不需要 component 值
   - 顶级菜单作为分组容器，不需要指定组件路径
   - 示例：系统管理菜单

2. **只有最后一级的菜单**才需要 component 值
   - 如果菜单没有子菜单，则需要指定 component
   - 如果菜单有子菜单，则不需要指定 component

3. **非菜单类型**（如 button）不需要 component 值
   - 按钮权限只用于权限控制，不涉及页面路由

4. **所有页面组件的菜单**在前端处理时都拉平挂载在 Layouts 框架组件下
   - 前端会将菜单数据转换为路由，所有页面路由都会挂载到 Layout 布局下
   - 不需要在前端维护嵌套的路由结构

** Seeder 示例：**

```php
<?php

private function createPermissions(): void
{
    $permissions = [
        // 顶级菜单（无 component）
        [
            'title' => '系统管理',
            'name' => 'system',
            'type' => 'menu',
            'parent_id' => 0,
            'path' => '/system',
            'component' => null,  // 顶级菜单不需要 component
            'meta' => json_encode([
                'icon' => 'Setting',
                'hidden' => false,
                'hiddenBreadcrumb' => false,
                'keepAlive' => false
            ]),
            'sort' => 1,
            'status' => 1,
        ],

        // 最后一级菜单（有 component）
        [
            'title' => '用户管理',
            'name' => 'system.users',
            'type' => 'menu',
            'parent_id' => 0,
            'path' => '/system/users',
            'component' => 'system/users/index',  // 最后一级菜单需要 component
            'meta' => json_encode([
                'icon' => 'User',
                'hidden' => false,
                'hiddenBreadcrumb' => false,
                'keepAlive' => true
            ]),
            'sort' => 1,
            'status' => 1,
        ],

        // 按钮权限（无 component）
        [
            'title' => '查看用户',
            'name' => 'system.users.view',
            'type' => 'button',
            'parent_id' => 0,
            'path' => 'admin.users.index',
            'component' => null,  // 非菜单类型不需要 component
            'meta' => null,
            'sort' => 1,
            'status' => 1,
        ],

        // API 权限
        [
            'title' => '获取用户列表',
            'name' => 'system.users.list',
            'type' => 'api',
            'parent_id' => 0,
            'path' => 'admin.users.index',
            'component' => null,
            'meta' => null,
            'sort' => 1,
            'status' => 1,
        ],
    ];

    foreach ($permissions as $permission) {
        Permission::create($permission);
    }
}
```

**重要说明：**

- `title` 用于显示在菜单中的标题
- `name` 是权限的唯一标识编码，用于前端路由和权限验证
- `parent_id` 主要用于构建菜单树的层级关系（侧边栏显示）
- `path` 用于菜单类型的路由路径，或 API 类型的接口路由名称
- `component` 值只需要在最后一级菜单（叶子节点）中设置
- 前端会根据 `type` 字段判断是否需要加载组件

## 认证与授权

### JWT 认证

使用 `tymon/jwt-auth` 实现 JWT 认证:

```php
// 登录获取 token
$token = auth('api')->attempt($credentials);

// 使用 token 认证
$user = auth('api')->user();

// 刷新 token
$newToken = auth('api')->refresh();

// 登出
auth('api')->logout();
```

### RBAC 权限控制

基于角色的访问控制 (Role-Based Access Control):

- User (用户) - Role (角色) - Permission (权限)
- 多对多关系设计

## 常用命令

### Laravel 命令

```bash
# 创建基础模块控制器
php artisan make:controller Auth/UserController

# 创建基础模块模型
php artisan make:model Auth/User

# 创建基础模块迁移
php artisan make:migration create_auth_users_table

# 执行迁移（包括所有模块）
php artisan migrate

# 回滚迁移
php artisan migrate:rollback

# 清除缓存
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Laravel-S 命令

```bash
# 启动服务
php bin/laravels start

# 停止服务
php bin/laravels stop

# 重启服务
php bin/laravels restart

# 重载服务（平滑重启）
php bin/laravels reload

# 查看状态
php bin/laravels status

# 查看帮助
php bin/laravels help
```

### Laravel Modules 命令

```bash
# 创建模块
php artisan module:make ModuleName

# 列出所有模块
php artisan module:list

# 启用模块
php artisan module:enable ModuleName

# 禁用模块
php artisan module:disable ModuleName

# 删除模块
php artisan module:delete ModuleName

# 模块迁移
php artisan module:migrate ModuleName

# 回滚模块迁移
php artisan module:migrate-rollback ModuleName

# 刷新模块迁移
php artisan module:migrate-refresh ModuleName

# 模块数据填充
php artisan module:seed ModuleName

# 重新发布模块配置
php artisan vendor:publish --tag=modules-config
```

## 代码质量

### PSR 规范

遵循 PSR-4 自动加载规范和 PSR-12 编码规范。

### 注释规范

- 类和方法添加 DocBlock 注释
- 复杂逻辑添加行内注释

**示例:**
```php
/**
 * 用户服务类
 *
 * @package App\Services\Auth
 */
class UserService
{
    /**
     * 创建用户
     *
     * @param array $data 用户数据
     * @return User
     */
    public function create(array $data): User
    {
        // 业务逻辑
    }
}
```

## 模块开发规范

### 1. 模块独立性

每个业务模块应保持独立，避免直接依赖其他业务模块：

- 模块间通信通过接口或事件实现
- 避免跨模块直接调用服务类
- 使用 Laravel 事件系统实现模块间解耦

### 2. 模块配置

每个业务模块应提供配置文件：

```php
// Modules/Blog/config/blog.php
return [
    'per_page' => 20,
    'status' => [
        'draft' => 0,
        'published' => 1,
    ],
];
```

### 3. 模块 README

每个业务模块应包含 README.md 文档，说明：

- 模块功能描述
- API 接口列表
- 数据库表结构
- 依赖说明
- 使用示例

### 4. 模块版本控制

使用 `module.json` 文件管理模块版本：

```json
{
    "name": "Blog",
    "alias": "blog",
    "description": "Blog module",
    "keywords": [],
    "priority": 0,
    "providers": [
        "Modules\\Blog\\App\\Providers\\BlogServiceProvider"
    ],
    "files": []
}
```

## 异常处理

### 自定义异常

创建自定义异常类处理业务异常:

```php
<?php

namespace App\Exceptions;

use Exception;

class BusinessException extends Exception
{
    protected $code;
    protected $data;

    public function __construct(string $message, int $code = 400, $data = null)
    {
        parent::__construct($message, $code);
        $this->code = $code;
        $this->data = $data;
    }

    public function render()
    {
        return response()->json([
            'code' => $this->code,
            'message' => $this->message,
            'data' => $this->data
        ], $this->code);
    }
}
```

### 常见业务异常示例

```php
// 资源不存在异常
class NotFoundException extends BusinessException
{
    public function __construct(string $resource = '资源')
    {
        parent::__construct($resource . '不存在', 404);
    }
}

// 权限不足异常
class ForbiddenException extends BusinessException
{
    public function __construct(string $message = '权限不足')
    {
        parent::__construct($message, 403);
    }
}

// 参数验证异常
class ValidationException extends BusinessException
{
    public function __construct(array $errors)
    {
        parent::__construct('参数验证失败', 422, $errors);
    }
}
```

### 异常捕获与处理

在控制器中使用 try-catch 捕获异常:

```php
<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Exceptions\NotFoundException;
use App\Exceptions\ForbiddenException;

class User extends Controller
{
    public function update(Request $request, int $id)
    {
        try {
            $user = $this->userService->getById($id);
            
            if (!$user) {
                throw new NotFoundException('用户');
            }
            
            $result = $this->userService->update($id, $request->all());
            
            return response()->json([
                'code' => 200,
                'message' => '更新成功',
                'data' => $result
            ]);
        } catch (NotFoundException $e) {
            // 已捕获特定异常，直接抛出让 render 处理
            throw $e;
        } catch (\Exception $e) {
            // 捕获其他未预期的异常
            \Log::error('用户更新失败: ' . $e->getMessage(), [
                'user_id' => $id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new BusinessException('操作失败，请稍后重试', 500);
        }
    }
}
```

## 测试规范

### 单元测试

```bash
# 创建测试
php artisan make:test UserTest

# 运行测试
php artisan test
```

### 模块测试

```bash
# 创建模块测试
php artisan module:test PostTest Blog

# 运行所有测试
php artisan test
```

### 测试示例

#### 控制器测试

```php
<?php

namespace Tests\Feature;

use App\Models\Auth\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_user_list()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user, 'api')
            ->getJson('/admin/users');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'code',
                'message',
                'data' => [
                    'list',
                    'total',
                    'page',
                    'page_size'
                ]
            ]);
    }

    public function test_create_user()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        
        $userData = [
            'name' => '测试用户',
            'email' => 'test@example.com',
            'password' => 'password123'
        ];
        
        $response = $this->actingAs($admin, 'api')
            ->postJson('/admin/users', $userData);
        
        $response->assertStatus(200)
            ->assertJson([
                'code' => 200,
                'message' => '创建成功'
            ]);
            
        $this->assertDatabaseHas('auth_users', [
            'email' => 'test@example.com'
        ]);
    }
}
```

#### 服务层测试

```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Auth\User;
use App\Services\Auth\UserService;

class UserServiceTest extends TestCase
{
    private $userService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userService = app(UserService::class);
    }

    public function test_create_user()
    {
        $data = [
            'name' => '测试用户',
            'email' => 'test@example.com',
            'password' => 'password123'
        ];
        
        $user = $this->userService->create($data);
        
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('测试用户', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertNotNull($user->password);
    }

    public function test_get_user_by_id()
    {
        $user = User::factory()->create();
        
        $foundUser = $this->userService->getById($user->id);
        
        $this->assertNotNull($foundUser);
        $this->assertEquals($user->id, $foundUser->id);
    }
}
```

### 测试最佳实践

1. **使用测试工厂**：使用 Model Factory 生成测试数据
2. **独立性**：每个测试用例应该独立运行，不依赖其他测试
3. **覆盖率**：确保核心业务逻辑有足够的测试覆盖
4. **边界测试**：测试正常情况和异常情况
5. **使用 RefreshDatabase**：测试后自动清理数据库

## 部署注意事项

1. 生产环境关闭调试模式: `APP_ENV=production`, `APP_DEBUG=false`
2. 配置合适的 Worker 数量
3. 设置 `max_request` 防止内存泄漏
4. 配置日志轮转
5. 设置适当的超时时间
6. 确保所有模块的迁移都已执行

## 常见问题解决方案

### 1. 数据库连接问题

**问题**: SQLSTATE[HY000] [2002] Connection refused

**解决方案**:
```bash
# 检查 MySQL 服务状态
systemctl status mysql

# 启动 MySQL 服务
systemctl start mysql

# 检查数据库配置
cat .env | grep DB_
```

### 2. Redis 连接问题

**问题**: Connection refused [tcp://127.0.0.1:6379]

**解决方案**:
```bash
# 检查 Redis 服务状态
systemctl status redis

# 启动 Redis 服务
systemctl start redis

# 测试连接
redis-cli ping
```

### 3. JWT Token 过期问题

**问题**: Token has expired

**解决方案**:
```php
// 配置 JWT 过期时间
// config/jwt.php
'ttl' => env('JWT_TTL', 1440), // 过期时间（分钟）
'refresh_ttl' => env('JWT_REFRESH_TTL', 20160), // 刷新令牌过期时间（分钟）

// 前端处理 Token 过期
// 在 request.js 拦截器中处理
axios.interceptors.response.use(
  response => response,
  error => {
    if (error.response?.status === 401) {
      // Token 过期，刷新 Token 或跳转登录
      return refreshToken().then(newToken => {
        // 重新发送请求
        const config = error.config
        config.headers.Authorization = `Bearer ${newToken}`
        return axios(config)
      }).catch(() => {
        // 刷新失败，跳转登录
        router.push('/login')
        return Promise.reject(error)
      })
    }
    return Promise.reject(error)
  }
)
```

### 4. Swoole 热重载问题

**问题**: 代码修改后没有生效

**解决方案**:
```bash
# 平滑重启
php bin/laravels reload

# 如果还是不行，完全重启
php bin/laravels restart

# 开发环境使用文件监控
bin/fswatch  # Linux/Mac
```

### 5. 模块路由不生效

**问题**: 创建模块后路由无法访问

**解决方案**:
```bash
# 确保模块已启用
php artisan module:list

# 启用模块
php artisan module:enable ModuleName

# 清除路由缓存
php artisan route:clear

# 重新生成路由
php artisan route:cache
```

### 6. 权限验证不通过

**问题**: 返回 403 Forbidden

**解决方案**:
```php
// 检查中间件配置
// app/Http/Middleware/AdminAuthMiddleware.php

// 检查权限配置
// 确保权限节点已在数据库中创建
// 检查用户角色和权限分配

// 调试权限
\Log::info('当前用户权限:', [
    'user_id' => auth('admin')->id(),
    'roles' => auth('admin')->user()->roles->pluck('name'),
    'permissions' => auth('admin')->user()->getAllPermissions()->pluck('name')
]);
```

### 7. CORS 跨域问题

**问题**: 前端请求后端时出现跨域错误

**解决方案**:
```php
// app/Http/Middleware/CorsMiddleware.php
<?php

namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        
        if ($request->isMethod('OPTIONS')) {
            return response('', 200);
        }
        
        return $response;
    }
}

// 在 bootstrap/app.php 中注册中间件
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(App\Http\Middleware\CorsMiddleware::class);
})
```

### 8. 内存泄漏问题

**问题**: Worker 进程内存持续增长

**解决方案**:
```php
// config/laravels.php
'swoole' => [
    'enable_coroutine' => true,
    'worker_num' => 4,
    'max_request' => 5000,  // 处理 5000 个请求后重启 Worker
    'max_request_grace' => 500,  // 优雅重启时间
]

// 避免使用静态变量累积数据
// ❌ 错误
static $cache = [];
$cache[] = $data; // 会持续增长

// ✅ 正确
$cache = [];
// 或使用 Redis 缓存
Cache::put('key', $data, $ttl);
```

### 9. 文件上传问题

**问题**: 文件上传失败或文件大小限制

**解决方案**:
```php
// 修改 php.ini 配置
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300

// Laravel 配置
// config/filesystems.php
'disks' => [
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
    ],
]

// 控制器中验证
public function upload(Request $request)
{
    $request->validate([
        'file' => 'required|file|max:10240', // 最大 10MB
        'type' => 'required|in:image,document'
    ]);
    
    $file = $request->file('file');
    $path = $file->store('uploads', 'public');
    
    return response()->json([
        'code' => 200,
        'message' => '上传成功',
        'data' => [
            'url' => asset('storage/' . $path)
        ]
    ]);
}
```

### 10. 队列任务执行失败

**问题**: 队列任务执行失败或重复执行

**解决方案**:
```bash
# 查看队列状态
php artisan queue:failed

# 重试失败的任务
php artisan queue:retry all

# 清空失败队列
php artisan queue:flush

# 启动队列工作进程
php artisan queue:work --tries=3 --timeout=300

# 使用 Supervisor 管理队列进程
// /etc/supervisor/conf.d/laravel-worker.conf
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path-to-your-project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/path-to-your-project/storage/logs/worker.log
```

## 最佳实践

### 1. 服务层设计

```php
<?php

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Exceptions\NotFoundException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserService
{
    /**
     * 创建用户
     */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $data['password'] = Hash::make($data['password']);
            $user = User::create($data);
            
            // 关联角色
            if (!empty($data['role_ids'])) {
                $user->roles()->attach($data['role_ids']);
            }
            
            return $user;
        });
    }

    /**
     * 获取用户列表（分页）
     */
    public function getList(array $params): array
    {
        $query = User::query();
        
        // 搜索条件
        if (!empty($params['keyword'])) {
            $query->where(function ($q) use ($params) {
                $q->where('name', 'like', '%' . $params['keyword'] . '%')
                  ->orWhere('email', 'like', '%' . $params['keyword'] . '%');
            });
        }
        
        // 角色筛选
        if (!empty($params['role_id'])) {
            $query->whereHas('roles', function ($q) use ($params) {
                $q->where('id', $params['role_id']);
            });
        }
        
        // 排序
        $query->orderBy('created_at', 'desc');
        
        // 分页
        $page = $params['page'] ?? 1;
        $pageSize = $params['page_size'] ?? 20;
        
        $result = $query->paginate($pageSize, ['*'], 'page', $page);
        
        return [
            'list' => $result->items(),
            'total' => $result->total(),
            'page' => $page,
            'page_size' => $pageSize
        ];
    }

    /**
     * 更新用户
     */
    public function update(int $id, array $data): User
    {
        $user = $this->getById($id);
        
        if (!$user) {
            throw new NotFoundException('用户');
        }
        
        DB::transaction(function () use ($user, $data) {
            // 更新密码
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            
            $user->update($data);
            
            // 更新角色
            if (isset($data['role_ids'])) {
                $user->roles()->sync($data['role_ids']);
            }
        });
        
        return $user->fresh();
    }

    /**
     * 删除用户
     */
    public function delete(int $id): bool
    {
        $user = $this->getById($id);
        
        if (!$user) {
            throw new NotFoundException('用户');
        }
        
        return $user->delete();
    }

    /**
     * 根据 ID 获取用户
     */
    public function getById(int $id): ?User
    {
        return User::with(['roles', 'roles.permissions'])->find($id);
    }
}
```

### 2. 控制器最佳实践

```php
<?php

namespace App\Http\Controllers\Auth\Admin;

use Illuminate\Http\Request;
use App\Services\Auth\UserService;
use App\Exceptions\NotFoundException;

class User extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * 获取用户列表
     */
    public function index(Request $request)
    {
        $result = $this->userService->getList($request->all());
        
        return response()->json([
            'code' => 200,
            'message' => 'success',
            'data' => $result
        ]);
    }

    /**
     * 创建用户
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:auth_users,email',
            'password' => 'required|string|min:6',
            'role_ids' => 'array',
            'role_ids.*' => 'exists:auth_roles,id'
        ]);
        
        $user = $this->userService->create($validated);
        
        return response()->json([
            'code' => 200,
            'message' => '创建成功',
            'data' => $user
        ]);
    }

    /**
     * 获取用户详情
     */
    public function show(int $id)
    {
        $user = $this->userService->getById($id);
        
        if (!$user) {
            throw new NotFoundException('用户');
        }
        
        return response()->json([
            'code' => 200,
            'message' => 'success',
            'data' => $user
        ]);
    }

    /**
     * 更新用户
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:50',
            'email' => 'sometimes|email|unique:auth_users,email,' . $id,
            'password' => 'sometimes|string|min:6',
            'role_ids' => 'array',
            'role_ids.*' => 'exists:auth_roles,id'
        ]);
        
        $user = $this->userService->update($id, $validated);
        
        return response()->json([
            'code' => 200,
            'message' => '更新成功',
            'data' => $user
        ]);
    }

    /**
     * 删除用户
     */
    public function destroy(int $id)
    {
        $this->userService->delete($id);
        
        return response()->json([
            'code' => 200,
            'message' => '删除成功',
            'data' => null
        ]);
    }
}
```

### 3. 数据库优化建议

```php
// 使用索引
Schema::table('auth_users', function (Blueprint $table) {
    $table->index('email');  // 单列索引
    $table->index(['status', 'created_at']);  // 复合索引
});

// 使用 Eager Loading 避免 N+1 查询
// ❌ 错误：会产生 N+1 查询
$users = User::all();
foreach ($users as $user) {
    echo $user->role->name;
}

// ✅ 正确：使用预加载
$users = User::with('role')->get();
foreach ($users as $user) {
    echo $user->role->name;
}

// 使用查询构建器优化
// ❌ 错误：获取所有数据后过滤
$users = User::all()->filter(function ($user) {
    return $user->status === 1;
});

// ✅ 正确：在数据库层面过滤
$users = User::where('status', 1)->get();

// 使用分页
$users = User::paginate(20);

// 使用缓存
use Illuminate\Support\Facades\Cache;

$users = Cache::remember('users.list', 60, function () {
    return User::with('roles')->get();
});
```

### 4. 日志记录规范

```php
// 使用不同级别的日志
\Log::debug('调试信息', ['data' => $data]);
\Log::info('操作日志', ['user_id' => $userId, 'action' => 'create']);
\Log::warning('警告信息', ['error' => $error]);
\Log::error('错误信息', ['exception' => $e->getMessage()]);

// 日志通道配置
// config/logging.php
'channels' => [
    'daily' => [
        'driver' => 'daily',
        'path' => storage_path('logs/laravel.log'),
        'level' => 'debug',
        'days' => 14,
    ],
    
    // 操作日志单独记录
    'operation' => [
        'driver' => 'daily',
        'path' => storage_path('logs/operation.log'),
        'level' => 'info',
        'days' => 30,
    ],
]

// 使用指定通道记录
\Log::channel('operation')->info('用户登录', ['user_id' => $userId]);
```

### 5. 代码审查要点

#### 安全性检查

- [ ] SQL 注入防护：使用参数绑定
- [ ] XSS 防护：输出时转义
- [ ] CSRF 防护：表单添加 CSRF token
- [ ] 文件上传：验证文件类型和大小
- [ ] 敏感数据：加密存储
- [ ] 权限验证：所有接口都需要权限验证

#### 性能检查

- [ ] 避免使用 `select(*)`，只查询需要的字段
- [ ] 使用索引优化查询
- [ ] 使用缓存减少数据库查询
- [ ] 使用 Eager Loading 避免 N+1 查询
- [ ] 大数据量使用分页

#### 代码质量检查

- [ ] 方法职责单一
- [ ] 命名规范清晰
- [ ] 注释完整
- [ ] 错误处理完善
- [ ] 代码复用性好

### 6. 监控和告警

#### 性能监控

```php
// 记录请求耗时
$startTime = microtime(true);

// 执行业务逻辑...

$endTime = microtime(true);
$duration = ($endTime - $startTime) * 1000; // 毫秒

if ($duration > 1000) {
    \Log::warning('慢查询告警', [
        'action' => $action,
        'duration' => $duration,
        'params' => $params
    ]);
}

// 使用 Laravel Telescope
// telescope 配置
// config/telescope.php
'watchers' => [
    Watchers\RequestWatcher::class => true,
    Watchers\QueryWatcher::class => true,
    Watchers\JobWatcher::class => true,
]
```

#### 异常告警

```php
// app/Exceptions/Handler.php
public function report(Throwable $exception)
{
    // 生产环境发送告警
    if ($this->shouldReport($exception) && app()->environment('production')) {
        $this->sendAlert($exception);
    }
    
    parent::report($exception);
}

private function sendAlert($exception)
{
    // 发送到邮件、钉钉、企业微信等
    $message = sprintf(
        "错误类型: %s\n错误信息: %s\n文件: %s:%d\n",
        get_class($exception),
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    );
    
    // 发送告警
    // Mail::raw($message, ...);
}
```

## 安全规范

1. 所有用户输入必须经过验证
2. 敏感数据必须加密存储
3. 使用 CSRF 防护（API 除外）
4. 使用 HTTPS 传输
5. 定期更新依赖包
6. 不要在代码中硬编码密码或密钥
7. 模块间通信需进行权限验证

## 性能优化

1. 使用 Redis 缓存热点数据
2. 使用队列处理耗时任务
3. 优化数据库查询，避免 N+1 问题
4. 使用 Eager Loading
5. 合理使用索引
6. 使用 Swoole 协程提高并发性能
7. 模块按需加载，禁用不使用的模块

## Git 规范

### 提交信息格式

```
<type>(<scope>): <subject>

<body>

<footer>
```

**Type 类型:**
- `feat`: 新功能
- `fix`: 修复
- `docs`: 文档
- `style`: 格式
- `refactor`: 重构
- `test`: 测试
- `chore`: 构建/工具

**Scope 示例:**
- `auth`: 认证模块
- `system`: 系统模块
- `blog`: 博客业务模块
- `shop`: 商城业务模块

**示例:**
```
feat(auth): 添加用户登录功能

- 实现 JWT 认证
- 添加登录接口
- 完善权限验证

Closes #123
```

## 资源链接

- [Laravel 文档](https://laravel.com/docs)
- [Laravel-S 文档](https://github.com/hhxsv5/laravel-s)
- [Swoole 文档](https://www.swoole.com/)
- [JWT-Auth 文档](https://github.com/tymondesigns/jwt-auth)
- [Laravel Modules 文档](https://nwidart.com/laravel-modules/)
