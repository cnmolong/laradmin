<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Crontab;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Validator;

/**
 * 系统定时任务服务类
 */
class CrontabService
{
    /**
     * 获取定时任务列表
     *
     * @param array $filter 过滤条件
     * @param int $page 页码
     * @param int $pageSize 每页数量
     * @return array|Collection
     */
    public function getCrontabList(array $filter = [], int $page = 1, int $pageSize = 20)
    {
        $query = Crontab::query();

        if (isset($filter['title'])) {
            $query->where('title', 'like', '%' . $filter['title'] . '%');
        }
        if (isset($filter['type'])) {
            $query->where('type', $filter['type']);
        }
        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $query->orderBy('id', 'asc');

        if ($page > 0) {
            $total = $query->count();
            $data = $query->skip(($page - 1) * $pageSize)->take($pageSize)->get();

            return [
                'list' => $data,
                'total' => $total,
                'page' => $page,
                'page_size' => $pageSize,
                'total_pages' => ceil($total / $pageSize)
            ];
        }

        return $query->get();
    }

    /**
     * 根据ID获取定时任务
     *
     * @param int $id
     * @return Crontab|null
     */
    public function getCrontabById(int $id): ?Crontab
    {
        return Crontab::find($id);
    }

    /**
     * 创建定时任务
     *
     * @param array $data
     * @return Crontab
     */
    public function createCrontab(array $data): Crontab
    {
        // 验证数据
        $this->validateCrontabData($data);

        // 验证Cron表达式格式
        if (!$this->validateCronExpression($data['expression'])) {
            throw new \InvalidArgumentException('定时表达式格式不正确');
        }

        $crontab = new Crontab();
        $crontab->title = $data['title'];
        $crontab->type = $data['type'];
        $crontab->expression = $data['expression'];
        $crontab->command = $data['command'];
        $crontab->remark = $data['remark'] ?? null;
        $crontab->status = $data['status'] ?? 1;
        $crontab->save();

        return $crontab;
    }

    /**
     * 更新定时任务
     *
     * @param int $id
     * @param array $data
     * @return Crontab
     */
    public function updateCrontab(int $id, array $data): Crontab
    {
        // 验证数据
        $this->validateCrontabData($data, true);

        $crontab = Crontab::findOrFail($id);

        // 验证Cron表达式格式
        if (isset($data['expression']) && !$this->validateCronExpression($data['expression'])) {
            throw new \InvalidArgumentException('定时表达式格式不正确');
        }

        if (isset($data['title'])) {
            $crontab->title = $data['title'];
        }
        if (isset($data['type'])) {
            $crontab->type = $data['type'];
        }
        if (isset($data['expression'])) {
            $crontab->expression = $data['expression'];
        }
        if (isset($data['command'])) {
            $crontab->command = $data['command'];
        }
        if (isset($data['remark'])) {
            $crontab->remark = $data['remark'];
        }
        if (isset($data['status'])) {
            $crontab->status = $data['status'];
        }

        $crontab->save();

        return $crontab;
    }

    /**
     * 删除定时任务
     *
     * @param int $id
     * @return bool
     */
    public function deleteCrontab(int $id): bool
    {
        $crontab = Crontab::findOrFail($id);
        $crontab->delete();
        return true;
    }

    /**
     * 批量删除定时任务
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteCrontabs(array $ids): int
    {
        return Crontab::whereIn('id', $ids)->delete();
    }

    /**
     * 更新定时任务状态
     *
     * @param int $id
     * @param int $status
     * @return Crontab
     */
    public function updateStatus(int $id, int $status): Crontab
    {
        if (!in_array($status, [0, 1])) {
            throw new \InvalidArgumentException('状态必须是0或1');
        }

        $crontab = Crontab::findOrFail($id);
        $crontab->status = $status;
        $crontab->save();

        return $crontab;
    }

    /**
     * 批量更新定时任务状态
     *
     * @param array $ids
     * @param int $status
     * @return int
     */
    public function batchUpdateStatus(array $ids, int $status): int
    {
        if (!in_array($status, [0, 1])) {
            throw new \InvalidArgumentException('状态必须是0或1');
        }

        return Crontab::whereIn('id', $ids)->update(['status' => $status]);
    }

    /**
     * 获取启用的定时任务
     *
     * @return Collection
     */
    public function getEnabledTasks(): Collection
    {
        return Crontab::where('status', 1)->orderBy('id', 'asc')->get();
    }

    /**
     * 验证Cron表达式格式
     *
     * @param string $expression
     * @return bool
     */
    public function validateCronExpression(string $expression): bool
    {
        // 基本的Cron表达式验证
        $parts = explode(' ', trim($expression));
        if (count($parts) !== 5) {
            return false;
        }

        // 分 时 日 月 周
        $cronPattern = '/^(\*|([0-9\*\/\-\,]+)) (\*|([0-9\*\/\-\,]+)) (\*|([0-9\*\/\-\,L\?]+)) (\*|([0-9\*\/\-\,]+)) (\*|([0-9\*\/\-\,L\?]+))$/';

        return preg_match($cronPattern, $expression) === 1;
    }

    /**
     * 解析Cron表达式为中文描述
     *
     * @param string $expression
     * @return string
     */
    public function parseCronExpression(string $expression): string
    {
        $parts = explode(' ', trim($expression));

        if (count($parts) !== 5) {
            return '表达式格式错误';
        }

        list($minute, $hour, $day, $month, $week) = $parts;

        $result = '';

        // 解析月份
        if ($month === '*') {
            $result .= '每月 ';
        } elseif (strpos($month, '/') !== false) {
            $parts = explode('/', $month);
            $result .= "每{$parts[1]}个月 ";
        } else {
            $result .= "{$month}月 ";
        }

        // 解析日期
        if ($day === '*') {
            $result .= '每天 ';
        } elseif (strpos($day, '/') !== false) {
            $parts = explode('/', $day);
            $result .= "每{$parts[1]}天 ";
        } else {
            $result .= "{$day}日 ";
        }

        // 解析小时
        if ($hour === '*') {
            $result .= '每小时 ';
        } elseif (strpos($hour, '/') !== false) {
            $parts = explode('/', $hour);
            $result .= "每{$parts[1]}小时 ";
        } else {
            $result .= "{$hour}点 ";
        }

        // 解析分钟
        if ($minute === '*') {
            $result .= '每分钟 ';
        } elseif (strpos($minute, '/') !== false) {
            $parts = explode('/', $minute);
            $result .= "每{$parts[1]}分钟 ";
        } else {
            $result .= "{$minute}分 ";
        }

        return trim($result);
    }

    /**
     * 获取定时任务统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Crontab::count();
        $enabled = Crontab::where('status', 1)->count();
        $disabled = Crontab::where('status', 0)->count();
        $command = Crontab::where('type', 'command')->count();
        $url = Crontab::where('type', 'url')->count();
        $job = Crontab::where('type', 'job')->count();

        return [
            'total' => $total,
            'enabled' => $enabled,
            'disabled' => $disabled,
            'by_type' => [
                'command' => $command,
                'url' => $url,
                'job' => $job,
            ],
        ];
    }

    /**
     * 执行定时任务
     *
     * @param int $id
     * @return bool
     */
    public function execute(int $id): bool
    {
        $crontab = Crontab::findOrFail($id);

        if (!$crontab->isEnabled()) {
            throw new \InvalidArgumentException('定时任务已禁用');
        }

        // 根据类型执行不同的任务
        switch ($crontab->type) {
            case 'command':
                // 执行Artisan命令
                $exitCode = \Illuminate\Support\Facades\Artisan::call($crontab->command);
                if ($exitCode !== 0) {
                    throw new \RuntimeException('命令执行失败');
                }
                break;

            case 'url':
                // 执行HTTP请求
                try {
                    $response = \Illuminate\Support\Facades\Http::get($crontab->command);
                    if (!$response->successful()) {
                        throw new \RuntimeException('HTTP请求失败');
                    }
                } catch (\Exception $e) {
                    throw new \RuntimeException('HTTP请求失败: ' . $e->getMessage());
                }
                break;

            case 'job':
                // 执行队列任务
                $jobClass = $crontab->command;
                if (!class_exists($jobClass)) {
                    throw new \InvalidArgumentException('任务类不存在');
                }
                \Illuminate\Support\Facades\Bus::dispatch(new $jobClass);
                break;

            default:
                throw new \InvalidArgumentException('不支持的任务类型');
        }

        return true;
    }

    /**
     * 批量执行定时任务
     *
     * @param array $ids
     * @return array
     */
    public function batchExecute(array $ids): array
    {
        $results = [];

        foreach ($ids as $id) {
            try {
                $this->execute($id);
                $results[] = [
                    'id' => $id,
                    'success' => true,
                    'message' => '执行成功',
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'id' => $id,
                    'success' => false,
                    'message' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * 搜索定时任务
     *
     * @param string $keyword
     * @param int $limit
     * @return Collection
     */
    public function searchCrontabs(string $keyword, int $limit = 10): Collection
    {
        return Crontab::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('command', 'like', '%' . $keyword . '%')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取任务类型列表
     *
     * @return array
     */
    public function getTypeList(): array
    {
        return [
            'command' => '命令',
            'url' => 'URL请求',
            'job' => '队列任务',
        ];
    }

    /**
     * 获取下一个执行时间
     *
     * @param string $expression
     * @return string|null
     */
    public function getNextRunTime(string $expression): ?string
    {
        // 这里可以使用第三方库如dragonmantank/cron-expression
        // 简化实现，返回null
        return null;
    }

    /**
     * 验证定时任务数据
     *
     * @param array $data
     * @param bool $isUpdate 是否为更新操作
     * @return void
     * @throws \InvalidArgumentException
     */
    private function validateCrontabData(array $data, bool $isUpdate = false): void
    {
        $rules = [
            'title' => 'required|string|max:255',
            'type' => 'required|in:command,url,job',
            'expression' => 'required|string|max:100',
            'command' => 'required|string|max:500',
            'remark' => 'nullable|string|max:500',
            'status' => 'nullable|integer|in:0,1',
        ];

        if ($isUpdate) {
            $rules['id'] = 'required|integer';
        }

        $validator = Validator::make($data, $rules, [
            'title.required' => '请输入标题',
            'title.max' => '标题不能超过255个字符',
            'type.required' => '请选择任务类型',
            'type.in' => '任务类型必须是command、url或job',
            'expression.required' => '请输入定时表达式',
            'expression.max' => '定时表达式不能超过100个字符',
            'command.required' => '请输入命令',
            'command.max' => '命令不能超过500个字符',
            'remark.max' => '备注不能超过500个字符',
            'status.in' => '状态必须是0或1',
            'id.required' => '参数错误',
            'id.integer' => 'ID必须是整数',
        ]);

        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }
    }
}
