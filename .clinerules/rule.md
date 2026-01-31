# LarAdmin 项目开发规则文档

## 项目概述

这是一个前后端分离的项目，前端使用 Vue3 + Vite 开发的后台管理系统，后端使用 PHP 框架 Laravel 开发的 API 接口后端项目。

项目采用模块化开发架构，支持动态加载和管理功能模块。

---

## 技术栈

### 前端 (resources/admin)
- **框架**: Vue 3.5.26+
- **构建工具**: Vite 7.3.0+
- **UI 组件库**: Ant Design Vue 4.2.6
- **状态管理**: Pinia 3.0.4
- **路由**: Vue Router 4.6.4
- **HTTP 客户端**: Axios 1.13.2+
- **国际化**: Vue I18n 11.2.8
- **富文本编辑器**: CKEditor5 47.4.0
- **图标库**: @ant-design/icons-vue 7.0.1, @element-plus/icons-vue 2.3.2
- **图表**: ECharts 6.0.0
- **拖拽**: vuedraggable 4.0.3
- **进度条**: nprogress 0.2.0
- **状态持久化**: pinia-plugin-persistedstate 4.7.1
- **其他工具**: crypto-js, path-browserify

### 后端
- **语言**: PHP 8.2+
- **框架**: Laravel 11.0+
- **认证**: Tymon/JWT-Auth 2.1+
- **模块化**: Nwidart/laravel-modules 11.0+
- **WebSocket**: Workerman Gateway Worker 3.1+
- **文件存储**: Alphasnow/Aliyun-OSS-Laravel 4.9+
- **微信开发**: W7corp/EasyWeChat 6.15+
- **Excel 导入导出**: Dcat/Easy-Excel 1.1+

---

## 项目目录结构

```
laradmin/
├── app/                          # Laravel 核心应用目录
│   ├── Console/Commands/         # Artisan 命令
│   ├── Events/                   # 事件定义
│   ├── Http/                     # HTTP 层（控制器、中间件）
│   ├── Listeners/                # 事件监听器
│   ├── Models/                   # Eloquent 模型
│   ├── Providers/                # 服务提供者
│   ├── Services/                 # 业务逻辑层
│   ├── Support/                  # 辅助类
│   └── Traits/                   # Trait
├── bootstrap/                    # 框架启动文件
├── config/                       # 配置文件目录
├── database/                     # 数据库文件（迁移、种子、工厂）
├── lang/                         # 语言包
├── modules/                      # 功能模块目录
│   └── [ModuleName]/             # 具体模块
│       ├── App/                  # 模块应用代码
│       ├── Database/             # 模块数据库文件
│       ├── Resources/            # 模块资源文件
│       ├── Routes/               # 模块路由
│       └── Tests/                # 模块测试
├── public/                       # 公共访问目录
├── resources/                    # 资源文件
│   ├── admin/                    # 后台管理前端
│   │   ├── src/
│   │   │   ├── api/              # API 接口
│   │   │   ├── assets/           # 静态资源
│   │   │   ├── components/       # 公共组件
│   │   │   ├── config/           # 配置文件
│   │   │   ├── directives/       # 自定义指令
│   │   │   ├── layout/           # 布局组件
│   │   │   ├── locales/          # 国际化文件
│   │   │   ├── mixin/            # 混入
│   │   │   ├── pages/            # 页面组件
│   │   │   ├── router/           # 路由配置
│   │   │   ├── store/            # Pinia 状态管理
│   │   │   └── utils/            # 工具函数
│   │   └── package.json
│   ├── mobile/                   # 移动端前端
│   └── web/                      # Web 端
├── routes/                       # 路由定义
│   ├── admin.php                 # 后台路由
│   ├── api.php                   # API 路由
│   ├── console.php               # 命令行路由
│   └── web.php                   # Web 路由
├── storage/                      # 存储目录
├── tests/                        # 测试文件
├── vendor/                       # Composer 依赖
├── artisan                       # Artisan 命令行工具
├── composer.json                 # PHP 依赖配置
└── package.json                  # Node 依赖配置
```

---

## 开发环境设置

### 后端环境要求
- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 5.7 / MariaDB >= 10.3
- Redis >= 5.0
- Node.js >= 18.x

### 前端环境要求
- Node.js >= 20.19.0 或 >= 22.12.0
- npm >= 9.x / pnpm >= 8.x

---

## 常用命令

### 后端命令

```bash
# 安装项目依赖
composer install

# 运行项目初始化脚本
composer run install-project

# 生成应用密钥
php artisan key:generate

# 生成 JWT 密钥
php artisan jwt:secret

# 运行数据库迁移
php artisan migrate

# 运行数据库填充
php artisan db:seed

# 创建软链接（storage:link）
php artisan storage:link

# 清除缓存
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 启动开发服务器
php artisan serve

# 创建模块
php artisan module:make ModuleName

# 查看模块列表
php artisan module:list
```

### 前端命令（后台管理）

```bash
# 进入前端目录
cd resources/admin

# 安装依赖
npm install

# 启动开发服务器
npm run dev

# 构建生产版本
npm run build

# 预览生产构建
npm run preview
```

---

## 开发规范

### 命名规范

#### PHP
- **类名**: PascalCase (大驼峰)，如 `UserController`
- **方法名**: camelCase (小驼峰)，如 `getUserList`
- **变量名**: camelCase (小驼峰)
- **常量名**: UPPER_SNAKE_CASE，如 `MAX_RETRY_COUNT`
- **数据库表名**: snake_case (小写蛇形)，如 `user_profiles`
- **模型关联方法**: camelCase，如 `userOrders()`

#### Vue
- **组件名**: PascalCase，如 `UserList.vue`
- **文件名**: PascalCase (组件文件)，kebab-case (工具文件)
- **变量/函数**: camelCase
- **常量**: UPPER_SNAKE_CASE
- **CSS 类名**: kebab-case

### 代码规范

#### 后端 Laravel
- 遵循 PSR-4 自动加载规范
- 使用 Laravel Pint 进行代码格式化：`./vendor/bin/pint`
- 控制器只处理 HTTP 请求/响应，业务逻辑放在 Service 层
- 使用 Request 类进行数据验证
- 使用 Resource 类进行数据格式化
- 数据库操作优先使用 Eloquent ORM

#### 前端 Vue
- 使用 Composition API (`<script setup>`)
- 组件使用单文件组件 (.vue)
- 使用 Pinia 进行状态管理（支持状态持久化）
- 使用 Vue Router 进行路由管理
- 使用 Ant Design Vue 作为 UI 组件库
- API 请求统一封装在 `api/` 目录下
- 工具函数统一放在 `utils/` 目录下
- 使用 ESLint 9 和 Prettier 进行代码格式化

### 注释规范

#### PHP DocBlock
```php
/**
 * 获取用户列表
 *
 * @param Request $request 请求对象
 * @return JsonResponse JSON 响应
 */
public function index(Request $request): JsonResponse
{
    // ...
}
```

#### Vue JSDoc
```javascript
/**
 * 获取用户信息
 * @param {number} userId 用户ID
 * @returns {Promise<User>} 用户信息
 */
async function getUserInfo(userId) {
  // ...
}
```

---

## Git 提交规范

### 提交信息格式

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Type 类型
- `feat`: 新功能
- `fix`: Bug 修复
- `docs`: 文档更新
- `style`: 代码格式调整（不影响功能）
- `refactor`: 重构代码
- `perf`: 性能优化
- `test`: 测试相关
- `chore`: 构建/工具链相关
- `revert`: 回退提交

### 示例
```bash
feat(admin): 添加用户批量导出功能

- 支持导出 Excel 格式
- 添加导出进度显示
- 优化大数据量导出性能

Closes #123
```

---

## 模块开发规范

### 模块结构
每个功能模块应包含以下核心目录：
- `App/Http/Controllers/` - 控制器
- `App/Models/` - 模型
- `App/Services/` - 服务层
- `Database/Migrations/` - 数据库迁移
- `Database/Seeders/` - 数据填充
- `Resources/views/` - 视图文件（如有）
- `Routes/` - 路由定义

### 模块创建
```bash
# 创建新模块
php artisan module:make ModuleName

# 创建带控制器的模块
php artisan module:make ModuleName --controller=UserController

# 创建带迁移的模块
php artisan module:make ModuleName --migration
```

---

## API 接口规范

### RESTful 风格
- `GET /api/resource` - 获取资源列表
- `GET /api/resource/{id}` - 获取单个资源
- `POST /api/resource` - 创建资源
- `PUT/PATCH /api/resource/{id}` - 更新资源
- `DELETE /api/resource/{id}` - 删除资源

### 响应格式
```json
{
  "code": 200,
  "message": "success",
  "data": {
    // 实际数据
  }
}
```

### 错误响应
```json
{
  "code": 400,
  "message": "参数错误",
  "errors": {
    // 详细错误信息
  }
}
```

---

## 安全规范

1. **敏感信息**：不要将 `.env`、密钥文件提交到版本控制
2. **输入验证**：所有用户输入必须经过验证和过滤
3. **SQL 注入**：使用参数绑定或 Eloquent ORM
4. **XSS 防护**：对输出内容进行转义
5. **CSRF 防护**：使用 Laravel CSRF Token
6. **权限控制**：使用中间件进行访问控制
7. **数据加密**：敏感数据使用 Laravel 加密功能

---

## 性能优化建议

### 后端
- 使用 Redis 缓存频繁查询的数据
- 使用队列处理耗时任务
- 数据库索引优化
- 使用 Eager Loading 避免 N+1 查询
- 启用 OPcache

### 前端
- 按需加载路由和组件
- 图片懒加载
- 使用 CDN 加速静态资源
- 开启 Gzip 压缩
- 合理使用 Keep-Alive

---

## 调试工具

### 后端
- Laravel DebugBar（已安装）
- Telescope（可选）
- 日志记录：`Log::info()`
- dd() / dump() 调试

### 前端
- Vue DevTools 浏览器扩展
- console.log() 调试
- Network 面板查看请求

---

## 部署说明

### 后端部署

#### 1. 服务器环境准备
```bash
# 确保已安装以下软件
# PHP 8.2+
# Composer 2.x
# MySQL 5.7+ / MariaDB 10.3+
# Redis 5.0+
# Nginx 或 Apache
```

#### 2. 代码部署
```bash
# 克隆代码到服务器
git clone <repository-url> /var/www/laradmin
cd /var/www/laradmin

# 切换到指定分支
git checkout production

# 拉取最新代码
git pull origin production
```

#### 3. 环境配置
```bash
# 复制环境配置文件
cp .env.example .env

# 编辑 .env 文件，配置以下关键项
nano .env

# 必需配置项：
# APP_NAME=YourAppName
# APP_ENV=production
# APP_DEBUG=false
# APP_URL=https://yourdomain.com
# DB_HOST=your-db-host
# DB_DATABASE=your-db-name
# DB_USERNAME=your-db-user
# DB_PASSWORD=your-db-password
# CACHE_DRIVER=redis
# QUEUE_CONNECTION=redis
# REDIS_HOST=your-redis-host
# REDIS_PASSWORD=your-redis-password
```

#### 4. 依赖安装
```bash
# 安装 PHP 依赖
composer install --no-dev --optimize-autoloader

# 生成应用密钥
php artisan key:generate

# 生成 JWT 密钥
php artisan jwt:secret
```

#### 5. 数据库迁移
```bash
# 备份数据库（生产环境必须）
mysqldump -u username -p database_name > backup_$(date +%Y%m%d_%H%M%S).sql

# 运行数据库迁移
php artisan migrate --force

# 填充基础数据（首次部署）
php artisan db:seed --force
```

#### 6. 缓存和优化
```bash
# 创建软链接
php artisan storage:link

# 清除所有缓存
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 缓存配置和路由（生产环境）
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 7. 文件权限设置
```bash
# 设置存储目录权限
chmod -R 755 storage bootstrap/cache

# 设置写入权限
chmod -R 775 storage bootstrap/cache

# 设置所有者（根据你的 web 服务器用户）
chown -R www-data:www-data storage bootstrap/cache
# 或者使用 nginx 用户
# chown -R nginx:nginx storage bootstrap/cache
```

#### 8. 队列和定时任务
```bash
# 配置 Supervisor 管理队列进程
sudo apt-get install supervisor

# 创建队列配置文件
sudo nano /etc/supervisor/conf.d/laradmin-worker.conf

# 配置内容：
[program:laradmin-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/laradmin/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/laradmin/storage/logs/worker.log
stopwaitsecs=3600

# 启动 Supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laradmin-worker:*

# 配置定时任务（crontab）
crontab -e

# 添加以下行：
* * * * * cd /var/www/laradmin && php artisan schedule:run >> /dev/null 2>&1
```

#### 9. Nginx 配置示例
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    root /var/www/laradmin/public;

    # SSL 证书配置
    ssl_certificate /path/to/your/cert.pem;
    ssl_certificate_key /path/to/your/key.pem;

    # 安全头
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### 10. 重启服务
```bash
# 重启 PHP-FPM
sudo systemctl restart php8.2-fpm

# 重启 Nginx
sudo systemctl restart nginx

# 检查服务状态
sudo systemctl status php8.2-fpm
sudo systemctl status nginx
sudo supervisorctl status
```

### 前端部署

#### 1. 环境准备
```bash
# 进入前端目录
cd resources/admin

# 确保使用正确的 Node.js 版本
node --version  # 应该是 20.19.0+ 或 22.12.0+
npm --version    # 应该是 9.x+
```

#### 2. 安装依赖
```bash
# 清理旧的依赖（可选）
rm -rf node_modules package-lock.json

# 安装生产依赖
npm install --production

# 或使用 pnpm（更快）
pnpm install --prod
```

#### 3. 环境变量配置
```bash
# 创建生产环境配置文件
cp .env.example .env.production

# 编辑 .env.production
nano .env.production

# 配置项示例：
# VITE_API_BASE_URL=https://api.yourdomain.com
# VITE_APP_TITLE=YourAppName
```

#### 4. 构建生产版本
```bash
# 构建生产版本
npm run build

# 构建完成后，dist 目录包含所有静态文件
ls -la dist/
```

#### 5. 部署到 Web 服务器

**方式一：部署到 Laravel public 目录**
```bash
# 复制 dist 内容到 Laravel 的 public/admin 目录
mkdir -p ../public/admin
cp -r dist/* ../public/admin/

# 或者使用软链接（开发环境）
ln -s $(pwd)/dist ../public/admin
```

**方式二：部署到独立服务器/CDN**
```bash
# 将 dist 目录上传到服务器
scp -r dist/* user@server:/var/www/admin/

# 或使用 rsync 同步
rsync -avz --delete dist/ user@server:/var/www/admin/
```

**方式三：部署到静态托管服务（如 Vercel, Netlify）**
```bash
# 安装相关 CLI 工具
npm install -g vercel
# 或
npm install -g netlify-cli

# 部署
vercel --prod
# 或
netlify deploy --prod
```

#### 6. Nginx 前端配置（独立部署）
```nginx
server {
    listen 443 ssl http2;
    server_name admin.yourdomain.com;
    root /var/www/admin;
    index index.html;

    # SSL 证书配置
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;

    # Gzip 压缩
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript;
    gzip_min_length 1000;

    # Vue Router history 模式支持
    location / {
        try_files $uri $uri/ /index.html;
    }

    # 静态资源缓存
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # 禁止访问隐藏文件
    location ~ /\. {
        deny all;
    }
}
```

#### 7. CDN 配置（推荐）
```bash
# 将 dist 目录上传到 CDN（如阿里云 OSS、腾讯云 COS、AWS S3）
# 配置 CDN 回源规则
# 启用 HTTPS
# 配置缓存策略：
#   - 静态资源：1年
#   - HTML 文件：不缓存或短时间缓存
```

### 部署后检查

#### 后端检查清单
- [ ] 访问 https://yourdomain.com 能看到正确页面
- [ ] API 接口正常响应
- [ ] 数据库连接正常
- [ ] Redis 连接正常
- [ ] 队列进程正常运行
- [ ] 定时任务正常执行
- [ ] 日志文件正常写入
- [ ] 文件上传功能正常

#### 前端检查清单
- [ ] 页面能正常加载
- [ ] API 请求正常（检查 Network 面板）
- [ ] 静态资源加载正常
- [ ] 登录功能正常
- [ ] 路由跳转正常
- [ ] 页面刷新后路由正常
- [ ] 控制台无错误

### 更新部署流程

#### 后端更新
```bash
# 拉取最新代码
git pull origin production

# 安装依赖
composer install --no-dev --optimize-autoloader

# 运行数据库迁移
php artisan migrate --force

# 清除缓存
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 重启队列进程
sudo supervisorctl restart laradmin-worker:*

# 重启服务
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

#### 前端更新
```bash
cd resources/admin

# 拉取最新代码
git pull origin production

# 安装依赖（如有更新）
npm install

# 构建生产版本
npm run build

# 部署到服务器
cp -r dist/* ../public/admin/
# 或上传到 CDN
```

### 回滚流程

#### 后端回滚
```bash
# 查看提交历史
git log --oneline

# 回滚到指定版本
git reset --hard <commit-hash>

# 恢复依赖（如有需要）
composer install

# 数据库回滚（谨慎操作）
php artisan migrate:rollback --step=1
```

#### 前端回滚
```bash
# 切换到指定版本
git checkout <commit-hash>

# 重新构建
npm run build

# 重新部署
cp -r dist/* ../public/admin/
```

### 监控和日志

#### 后端日志
```bash
# 查看应用日志
tail -f storage/logs/laravel.log

# 查看队列日志
tail -f storage/logs/worker.log

# 查看系统日志
tail -f /var/log/nginx/error.log
tail -f /var/log/php8.2-fpm.log
```

#### 前端监控
- 使用 Sentry 或类似工具进行错误监控
- 配置 Google Analytics 分析用户行为
- 使用 Lighthouse 定期检查性能

### 性能优化

#### 后端优化
```bash
# 启用 OPcache
# 编辑 php.ini，添加：
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60

# 重启 PHP-FPM
sudo systemctl restart php8.2-fpm
```

#### 前端优化
- 启用代码分割和懒加载
- 压缩图片资源
- 使用 WebP 格式
- 配置 CDN 加速
- 启用 HTTP/2 或 HTTP/3
- 预加载关键资源

---

## 注意事项

1. 开发前请先阅读 README.md 了解项目详情
2. 遵循团队代码规范，保持代码风格统一
3. 提交代码前先运行测试，确保功能正常
4. 重要修改需要先创建分支，通过 Pull Request 合并
5. 定期更新依赖包，及时修复安全漏洞
6. 遇到问题及时沟通，避免重复造轮子

---

## 相关资源

- [Laravel 官方文档](https://laravel.com/docs/11.x)
- [Vue 3 官方文档](https://vuejs.org/)
- [Element Plus 文档](https://element-plus.org/)
- [Vite 官方文档](https://vitejs.dev/)
- [Laravel Modules 文档](https://nwidart.com/laravel-modules/v11/introduction)
