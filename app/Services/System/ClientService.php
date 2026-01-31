<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Client;
use Illuminate\Database\Eloquent\Collection;

/**
 * 客户端服务类
 */
class ClientService
{
    /**
     * 获取客户端列表
     *
     * @param array $filter 过滤条件
     * @param int $page 页码
     * @param int $pageSize 每页数量
     * @return array|Collection
     */
    public function getClientList(array $filter = [], int $page = 1, int $pageSize = 20)
    {
        $query = Client::query();

        if (isset($filter['title'])) {
            $query->where('title', 'like', '%' . $filter['title'] . '%');
        }
        if (isset($filter['app_id'])) {
            $query->where('app_id', $filter['app_id']);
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
     * 根据ID获取客户端
     *
     * @param int $id
     * @return Client|null
     */
    public function getClientById(int $id): ?Client
    {
        return Client::find($id);
    }

    /**
     * 根据App ID获取客户端
     *
     * @param string $appId
     * @return Client|null
     */
    public function getClientByAppId(string $appId): ?Client
    {
        return Client::where('app_id', $appId)->first();
    }

    /**
     * 创建客户端
     *
     * @param array $data
     * @return Client
     */
    public function createClient(array $data): Client
    {
        // 验证标题
        if (empty($data['title'])) {
            throw new \InvalidArgumentException('请输入标题');
        }

        $client = new Client();
        $client->title = $data['title'];
        $client->app_id = uniqid('app_', true);
        $client->secret = md5(uniqid('secret_', true));
        $client->redirect = $data['redirect'] ?? '';
        $client->status = $data['status'] ?? 1;
        $client->save();

        return $client;
    }

    /**
     * 更新客户端
     *
     * @param int $id
     * @param array $data
     * @return Client
     */
    public function updateClient(int $id, array $data): Client
    {
        $client = Client::findOrFail($id);

        if (isset($data['title'])) {
            $client->title = $data['title'];
        }
        if (isset($data['redirect'])) {
            $client->redirect = $data['redirect'];
        }
        if (isset($data['status'])) {
            $client->status = $data['status'];
        }

        $client->save();

        return $client;
    }

    /**
     * 删除客户端
     *
     * @param int $id
     * @return bool
     */
    public function deleteClient(int $id): bool
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return true;
    }

    /**
     * 批量删除客户端
     *
     * @param array $ids
     * @return int
     */
    public function batchDeleteClients(array $ids): int
    {
        return Client::whereIn('id', $ids)->delete();
    }

    /**
     * 批量更新状态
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

        return Client::whereIn('id', $ids)->update(['status' => $status]);
    }

    /**
     * 重置密钥
     *
     * @param int $id
     * @return Client
     */
    public function resetSecret(int $id): Client
    {
        $client = Client::findOrFail($id);
        $client->secret = md5(uniqid('secret_', true));
        $client->save();

        return $client;
    }

    /**
     * 重置App ID和密钥
     *
     * @param int $id
     * @return Client
     */
    public function resetCredentials(int $id): Client
    {
        $client = Client::findOrFail($id);
        $client->app_id = uniqid('app_', true);
        $client->secret = md5(uniqid('secret_', true));
        $client->save();

        return $client;
    }

    /**
     * 验证客户端凭证
     *
     * @param string $appId
     * @param string $secret
     * @return Client|null
     */
    public function verifyCredentials(string $appId, string $secret): ?Client
    {
        return Client::where('app_id', $appId)
            ->where('secret', $secret)
            ->where('status', 1)
            ->first();
    }

    /**
     * 搜索客户端
     *
     * @param string $keyword
     * @param int $limit
     * @return Collection
     */
    public function searchClients(string $keyword, int $limit = 10): Collection
    {
        return Client::where('title', 'like', '%' . $keyword . '%')
            ->orWhere('app_id', 'like', '%' . $keyword . '%')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取客户端统计信息
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = Client::count();
        $active = Client::where('status', 1)->count();
        $inactive = Client::where('status', 0)->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
        ];
    }

    /**
     * 激活客户端
     *
     * @param int $id
     * @return Client
     */
    public function activate(int $id): Client
    {
        return $this->updateClient($id, ['status' => 1]);
    }

    /**
     * 停用客户端
     *
     * @param int $id
     * @return Client
     */
    public function deactivate(int $id): Client
    {
        return $this->updateClient($id, ['status' => 0]);
    }
}
