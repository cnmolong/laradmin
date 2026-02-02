<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\WebSocket;

use Hhxsv5\LaravelS\Swoole\WebSocketHandlerInterface;
use Illuminate\Support\Facades\Log;
use Swoole\Http\Request;
use Swoole\WebSocket\Frame;
use Swoole\WebSocket\Server;

/**
 * WebSocket处理类
 */
class WebSocketHandler implements WebSocketHandlerInterface
{
    /**
     * 已连接的客户端 [fd => userId]
     */
    protected array $clients = [];

    /**
     * 用户连接映射 [userId => [fd1, fd2, ...]]
     */
    protected array $userConnections = [];

    /**
     * 构造函数
     */
    public function __construct()
    {
    }

    /**
     * 建立连接
     *
     * @param Server $server
     * @param Request $request
     * @return void
     */
    public function onOpen(Server $server, Request $request): void
    {
        $fd = $request->fd;

        // 从URL或Header获取用户信息
        $userId = $request->get['user_id'] ?? null;

        if ($userId) {
            $this->clients[$fd] = $userId;
            $this->userConnections[$userId][] = $fd;

            Log::info('WebSocket连接建立', [
                'fd' => $fd,
                'user_id' => $userId,
                'total_clients' => count($this->clients),
            ]);

            // 发送连接成功消息
            $server->push($fd, json_encode([
                'event' => 'connected',
                'data' => [
                    'fd' => $fd,
                    'message' => '连接成功',
                ],
            ]));
        }
    }

    /**
     * 收到消息
     *
     * @param Server $server
     * @param Frame $frame
     * @return void
     */
    public function onMessage(Server $server, Frame $frame): void
    {
        $fd = $frame->fd;

        try {
            $data = json_decode($frame->data, true);

            if (!$data || !isset($data['event'])) {
                $server->push($fd, json_encode([
                    'event' => 'error',
                    'data' => [
                        'message' => '无效的消息格式',
                    ],
                ]));
                return;
            }

            $event = $data['event'];
            $payload = $data['data'] ?? [];

            Log::info('WebSocket收到消息', [
                'fd' => $fd,
                'event' => $event,
                'payload' => $payload,
            ]);

            // 根据事件类型处理
            $response = $this->handleEvent($server, $fd, $event, $payload);

            if ($response) {
                $server->push($fd, json_encode($response));
            }
        } catch (\Throwable $e) {
            Log::error('WebSocket消息处理失败', [
                'fd' => $fd,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $server->push($fd, json_encode([
                'event' => 'error',
                'data' => [
                    'message' => '消息处理失败',
                ],
            ]));
        }
    }

    /**
     * 处理WebSocket事件
     *
     * @param Server $server
     * @param int $fd
     * @param string $event
     * @param array $payload
     * @return array|null
     */
    protected function handleEvent(Server $server, int $fd, string $event, array $payload): ?array
    {
        return match ($event) {
            'ping' => [
                'event' => 'pong',
                'data' => [
                    'timestamp' => time(),
                ],
            ],
            'broadcast' => $this->handleBroadcast($server, $fd, $payload),
            'send_to_user' => $this->handleSendToUser($server, $fd, $payload),
            'send_to_users' => $this->handleSendToUsers($server, $fd, $payload),
            default => [
                'event' => 'error',
                'data' => [
                    'message' => '未知的事件',
                    'event' => $event,
                ],
            ],
        };
    }

    /**
     * 处理广播消息
     *
     * @param Server $server
     * @param int $fd
     * @param array $payload
     * @return array
     */
    protected function handleBroadcast(Server $server, int $fd, array $payload): array
    {
        $message = $payload['message'] ?? '';

        $this->broadcast($server, [
            'event' => 'broadcast',
            'data' => [
                'from' => $fd,
                'message' => $message,
                'timestamp' => time(),
            ],
        ], [$fd]); // 排除发送者

        return [
            'event' => 'broadcast_success',
            'data' => [
                'message' => '广播成功',
            ],
        ];
    }

    /**
     * 处理发送给指定用户
     *
     * @param Server $server
     * @param int $fd
     * @param array $payload
     * @return array
     */
    protected function handleSendToUser(Server $server, int $fd, array $payload): array
    {
        $userId = $payload['user_id'] ?? null;
        $message = $payload['message'] ?? '';

        if (!$userId) {
            return [
                'event' => 'error',
                'data' => [
                    'message' => '用户ID不能为空',
                ],
            ];
        }

        $result = $this->sendToUser($server, $userId, [
            'event' => 'message',
            'data' => [
                'from' => $fd,
                'message' => $message,
                'timestamp' => time(),
            ],
        ]);

        return [
            'event' => 'send_to_user_result',
            'data' => [
                'success' => $result,
                'message' => $result ? '发送成功' : '发送失败',
            ],
        ];
    }

    /**
     * 处理发送给多个用户
     *
     * @param Server $server
     * @param int $fd
     * @param array $payload
     * @return array
     */
    protected function handleSendToUsers(Server $server, int $fd, array $payload): array
    {
        $userIds = $payload['user_ids'] ?? [];
        $message = $payload['message'] ?? '';

        if (empty($userIds)) {
            return [
                'event' => 'error',
                'data' => [
                    'message' => '用户ID列表不能为空',
                ],
            ];
        }

        $results = [];
        foreach ($userIds as $userId) {
            $results[$userId] = $this->sendToUser($server, $userId, [
                'event' => 'message',
                'data' => [
                    'from' => $fd,
                    'message' => $message,
                    'timestamp' => time(),
                ],
            ]);
        }

        return [
            'event' => 'send_to_users_result',
            'data' => [
                'results' => $results,
            ],
        ];
    }

    /**
     * 广播消息给所有客户端
     *
     * @param Server $server
     * @param array $data
     * @param array $exclude 排除的fd
     * @return int
     */
    public function broadcast(Server $server, array $data, array $exclude = []): int
    {
        $message = json_encode($data);
        $count = 0;

        foreach ($server->connections as $fd) {
            if ($server->isEstablished($fd) && !in_array($fd, $exclude)) {
                $server->push($fd, $message);
                $count++;
            }
        }

        return $count;
    }

    /**
     * 发送消息给指定用户
     *
     * @param Server $server
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function sendToUser(Server $server, int $userId, array $data): bool
    {
        if (!isset($this->userConnections[$userId])) {
            return false;
        }

        $message = json_encode($data);
        $success = false;

        foreach ($this->userConnections[$userId] as $fd) {
            if ($server->isEstablished($fd)) {
                $server->push($fd, $message);
                $success = true;
            }
        }

        return $success;
    }

    /**
     * 发送消息给指定用户组
     *
     * @param Server $server
     * @param array $userIds
     * @param array $data
     * @return int
     */
    public function sendToUsers(Server $server, array $userIds, array $data): int
    {
        $count = 0;
        foreach ($userIds as $userId) {
            if ($this->sendToUser($server, $userId, $data)) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * 连接关闭
     *
     * @param Server $server
     * @param $fd
     * @param $reactorId
     * @return void
     */
    public function onClose(Server $server, $fd, $reactorId)
    {
        if (isset($this->clients[$fd])) {
            $userId = $this->clients[$fd];

            // 移除用户连接映射
            $this->userConnections[$userId] = array_values(array_filter(
                $this->userConnections[$userId],
                fn($connFd) => $connFd !== $fd
            ));

            // 如果用户没有其他连接，移除用户
            if (empty($this->userConnections[$userId])) {
                unset($this->userConnections[$userId]);
            }

            unset($this->clients[$fd]);

            Log::info('WebSocket连接关闭', [
                'fd' => $fd,
                'user_id' => $userId,
                'reactor_id' => $reactorId,
                'remaining_clients' => count($this->clients),
            ]);
        }
    }

    /**
     * 获取当前连接数
     *
     * @return int
     */
    public function getConnectionCount(): int
    {
        return count($this->clients);
    }

    /**
     * 获取用户连接数
     *
     * @param int $userId
     * @return int
     */
    public function getUserConnectionCount(int $userId): int
    {
        return isset($this->userConnections[$userId]) ? count($this->userConnections[$userId]) : 0;
    }

    /**
     * 获取在线用户列表
     *
     * @return array
     */
    public function getOnlineUsers(): array
    {
        return array_keys($this->userConnections);
    }

    /**
     * 获取连接的客户端
     *
     * @return array
     */
    public function getClients(): array
    {
        return $this->clients;
    }
}
