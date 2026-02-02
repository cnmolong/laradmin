# WebSocket 使用指南

## 概述

本项目集成了 WebSocket 功能，用于实现实时双向通信。前端使用原生 WebSocket API 封装，后端使用 Swoole WebSocket 服务器。

## 后端配置

### 1. 启动 WebSocket 服务

使用 LaravelS 启动 WebSocket 服务：

```bash
# 开发环境
php bin/laravels start

# 生产环境（守护进程）
php bin/laravels start -d

# 停止服务
php bin/laravels stop

# 重启服务
php bin/laravels restart

# 查看状态
php bin/laravels status
```

### 2. 配置文件

WebSocket 配置位于 `config/laravels.php`：

```php
'websocket' => [
    'enable' => true,
    'handler' => \App\WebSocket\WebSocketHandler::class,
],
```

### 3. WebSocket 处理器

WebSocket 处理器位于 `app/WebSocket/WebSocketHandler.php`，包含以下功能：

- `onOpen` - 连接建立
- `onMessage` - 收到消息
- `onClose` - 连接关闭
- `broadcast` - 广播消息
- `sendToUser` - 发送消息给指定用户
- `sendToUsers` - 发送消息给多个用户

## 前端配置

### 1. 配置文件

在 `resources/admin/src/config/index.js` 中配置 WebSocket：

```javascript
//WebSocket 配置
WEBSOCKET: {
    //是否启用 WebSocket
    ENABLE: true,
    //是否自动重连
    RECONNECT: true,
    //重连间隔（毫秒）
    RECONNECT_INTERVAL: 3000,
    //最大重连次数
    MAX_RECONNECT_ATTEMPTS: Infinity,
    //心跳间隔（毫秒）
    HEARTBEAT_INTERVAL: 30000,
}
```

### 2. 自动连接

WebSocket 会在用户登录后自动连接，在 `userbar.vue` 组件中集成：

```vue
<script setup>
import { useWebSocket } from '@/hooks/useWebSocket'
import config from '@/config/index'

const { connect, disconnect } = useWebSocket()

onMounted(async () => {
    // 连接 WebSocket
    if (config.WEBSOCKET.ENABLE && userStore.isLoggedIn) {
        try {
            await connect()
        } catch (error) {
            console.error('WebSocket 连接失败:', error)
        }
    }
})

onUnmounted(() => {
    // 断开 WebSocket
    disconnect()
})
</script>
```

## 使用方式

### 1. 在组件中使用（使用 Hooks）

```vue
<template>
    <div>
        <a-button @click="sendBroadcast">发送广播</a-button>
        <a-button @click="sendToUser">发送给用户</a-button>
        <p>连接状态: {{ wsStore.isConnected ? '已连接' : '未连接' }}</p>
    </div>
</template>

<script setup>
import { useWebSocket } from '@/hooks/useWebSocket'

const { wsStore, send, broadcast, sendToUser, on } = useWebSocket()

// 监听消息
on('broadcast', (data) => {
    console.log('收到广播:', data)
})

on('message', (data) => {
    console.log('收到消息:', data)
})

// 发送广播
function sendBroadcast() {
    broadcast('这是一条广播消息')
}

// 发送给指定用户
function sendToUser() {
    sendToUser(123, '这是给用户123的消息')
}
</script>
```

### 2. 在组件中使用（自动连接和断开）

```vue
<script setup>
import { useWebSocketAuto } from '@/hooks/useWebSocket'

const { send, broadcast, sendToUser, on } = useWebSocketAuto()

// 组件挂载时自动连接，卸载时自动断开
// 使用方式同上
</script>
```

### 3. 直接使用 Store

```vue
<script setup>
import { useWebSocketStore } from '@/stores/modules/websocket'

const wsStore = useWebSocketStore()

// 连接
await wsStore.connect()

// 发送消息
wsStore.send('ping')
wsStore.broadcast('广播消息')
wsStore.sendToUser(123, '消息')
wsStore.sendToUsers([123, 456], '群发消息')

// 监听事件
wsStore.on('broadcast', (data) => {
    console.log('收到广播:', data)
})

// 获取状态
console.log('连接状态:', wsStore.isConnected)
console.log('消息列表:', wsStore.messages)
</script>
```

### 4. 使用 WebSocketStatus 组件

项目提供了 `WebSocketStatus` 组件，显示连接状态和消息列表：

```vue
<template>
    <WebSocketStatus />
</template>

<script setup>
import WebSocketStatus from '@/components/WebSocketStatus.vue'
</script>
```

组件功能：
- 显示连接状态指示器（绿色=已连接，橙色=重连中，红色=未连接）
- 显示未读消息数量
- 点击图标打开消息抽屉查看所有消息
- 支持清空消息列表

## 消息格式

### 客户端发送消息

```javascript
{
    "event": "事件类型",
    "data": {
        // 事件数据
    }
}
```

### 服务端返回消息

```javascript
{
    "event": "事件类型",
    "data": {
        // 返回数据
    }
}
```

## 支持的事件

### 客户端发送的事件

| 事件 | 说明 | 数据格式 |
|------|------|----------|
| `ping` | 心跳检测 | `null` |
| `broadcast` | 广播消息 | `{ message: string }` |
| `send_to_user` | 发送给指定用户 | `{ user_id: number, message: string }` |
| `send_to_users` | 发送给多个用户 | `{ user_ids: number[], message: string }` |

### 服务端返回的事件

| 事件 | 说明 | 数据格式 |
|------|------|----------|
| `connected` | 连接成功 | `{ fd: number, message: string }` |
| `pong` | 心跳响应 | `{ timestamp: number }` |
| `broadcast` | 收到广播 | `{ from: number, message: string, timestamp: number }` |
| `message` | 收到消息 | `{ from: number, message: string, timestamp: number }` |
| `error` | 错误消息 | `{ message: string }` |
| `broadcast_success` | 广播成功 | `{ message: string }` |
| `send_to_user_result` | 发送给用户结果 | `{ success: boolean, message: string }` |
| `send_to_users_result` | 发送给多个用户结果 | `{ results: { [userId]: boolean } }` |

## 后端推送消息示例

### 广播消息

```php
use App\WebSocket\WebSocketHandler;

// 在控制器或其他地方获取 WebSocket 实例
$wsHandler = app(WebSocketHandler::class);

// 获取 Swoole 服务器实例（需要传入）
$wsHandler->broadcast($server, [
    'event' => 'notification',
    'data' => [
        'title' => '系统通知',
        'message' => '这是一条系统通知',
        'timestamp' => time()
    ]
])
```

### 发送给指定用户

```php
$wsHandler->sendToUser($server, 123, [
    'event' => 'notification',
    'data' => [
        'title' => '个人消息',
        'message' => '这是一条个人消息',
        'timestamp' => time()
    ]
])
```

### 发送给多个用户

```php
$wsHandler->sendToUsers($server, [123, 456, 789], [
    'event' => 'notification',
    'data' => [
        'title' => '群组消息',
        'message' => '这是一条群组消息',
        'timestamp' => time()
    ]
])
```

## 高级功能

### 1. 自定义事件处理

在后端 `WebSocketHandler` 的 `handleEvent` 方法中添加自定义事件处理：

```php
protected function handleEvent(Server $server, int $fd, string $event, array $payload): ?array
{
    return match ($event) {
        'ping' => [
            'event' => 'pong',
            'data' => ['timestamp' => time()],
        ],
        // 自定义事件
        'custom_event' => $this->handleCustomEvent($server, $fd, $payload),
        default => [
            'event' => 'error',
            'data' => [
                'message' => '未知的事件',
                'event' => $event,
            ],
        ],
    };
}

protected function handleCustomEvent(Server $server, int $fd, array $payload): array
{
    // 处理自定义事件逻辑
    return [
        'event' => 'custom_response',
        'data' => ['result' => 'success']
    ];
}
```

### 2. 消息队列

如果连接未建立，发送的消息会自动加入队列，连接建立后会自动发送。

### 3. 自动重连

默认启用自动重连，可以在配置中禁用或调整重连参数：

```javascript
// 禁用自动重连
WEBSOCKET: {
    ENABLE: true,
    RECONNECT: false,
}

// 调整重连参数
WEBSOCKET: {
    ENABLE: true,
    RECONNECT: true,
    RECONNECT_INTERVAL: 5000, // 5秒
    MAX_RECONNECT_ATTEMPTS: 10, // 最多重连10次
}
```

### 4. 心跳检测

默认每 30 秒发送一次心跳，可以在配置中调整：

```javascript
WEBSOCKET: {
    HEARTBEAT_INTERVAL: 60000, // 60秒
}
```

## 注意事项

1. **服务端需要启动**：确保 LaravelS 服务已启动，否则无法连接
2. **用户认证**：连接时需要传递 `user_id` 参数，可以在 URL 中传递
3. **生产环境**：生产环境建议使用 `wss://` 协议（HTTPS）
4. **Nginx 配置**：如果使用 Nginx 代理，需要配置 WebSocket 支持：

```nginx
location / {
    proxy_pass http://127.0.0.1:5200;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
}
```

## 故障排查

### 1. 无法连接

- 检查 LaravelS 服务是否启动
- 检查防火墙是否允许 WebSocket 端口（默认 5200）
- 检查浏览器控制台是否有错误信息

### 2. 连接频繁断开

- 检查网络连接是否稳定
- 检查服务器负载是否过高
- 调整心跳间隔

### 3. 消息收不到

- 检查事件监听是否正确
- 检查消息格式是否正确
- 打开浏览器控制台查看 WebSocket 通信日志

## 相关文件

- `app/WebSocket/WebSocketHandler.php` - 后端 WebSocket 处理器
- `config/laravels.php` - WebSocket 配置
- `resources/admin/src/utils/websocket.js` - WebSocket 工具类
- `resources/admin/src/stores/modules/websocket.js` - WebSocket Store
- `resources/admin/src/hooks/useWebSocket.js` - WebSocket Hooks
- `resources/admin/src/components/WebSocketStatus.vue` - WebSocket 状态组件
- `resources/admin/src/config/index.js` - 前端配置
