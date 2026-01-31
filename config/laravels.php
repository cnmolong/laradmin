<?php

declare(strict_types=1);

/**
 * @see https://github.com/hhxsv5/laravel-s/blob/master/README-CN.md
 */
return [
    'enable' => env('LARAVELS_ENABLE', false),
    'listen_ip' => env('LARAVELS_LISTEN_IP', '127.0.0.1'),
    'listen_port' => (int)env('LARAVELS_LISTEN_PORT', 5200),
    'socket_type' => defined('SWOOLE_SOCK_TCP') ? SWOOLE_SOCK_TCP : 1,
    'enable_coroutine_runtime' => false,
    'timer' => [
        'enable' => false,
        'jobs' => [
            // Enable LaravelScheduleJob to run `php artisan schedule:run` every 1 minute.
            // new Hhxsv5\LaravelS\Illuminate\Schedule\LaravelScheduleJob(),
        ],
    ],
    'events' => [
    ],
    'swoole_tables' => [
        // 自定义共享内存表
    ],
    'register_providers' => [],
    'cleaners' => [
        // See https://github.com/hhxsv5/laravel-s/blob/master/README-CN.md#cleaner
    ],
    'swoole' => [
        'daemonize' => env('SWOOLE_DAEMONIZE', false),
        'dispatch_mode' => 2,
        'max_request' => (int)env('SWOOLE_MAX_REQUEST', 5000),
        'package_max_length' => 10 * 1024 * 1024,
        'reload_async' => true,
        'max_conn' => (int)env('SWOOLE_MAX_CONN', 1000),
        'heartbeat_check_interval' => 60,
        'heartbeat_idle_time' => 60,
        'buffer_output_size' => 2 * 1024 * 1024,
        'socket_buffer_size' => 128 * 1024 * 1024,
        'enable_coroutine' => false,
        'log_file' => storage_path('logs/swoole.log'),
        'log_level' => 4,
        'pid_file' => storage_path('laravels.pid'),
        'trace_flags' => 0,
        'worker_num' => (int)env('SWOOLE_WORKER_NUM', function_exists('swoole_cpu_num') ? swoole_cpu_num() : 4),
        'task_worker_num' => (int)env('SWOOLE_TASK_WORKER_NUM', 4),
        'task_ipc_mode' => 3,
        'task_max_request' => (int)env('SWOOLE_TASK_MAX_REQUEST', 5000),
        'document_root' => base_path('public'),
        'enable_static_handler' => true,
        'static_handler_locations' => ['/public', '/storage/app/public'],
    ],
    // 配合Gateway Worker使用
    'websocket' => [
        'enable' => env('WEBSOCKET_ENABLE', false),
        'handler' => \App\WebSocket\WebSocketHandler::class,
    ],
];
