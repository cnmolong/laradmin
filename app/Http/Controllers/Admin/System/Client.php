<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Http\Controllers\Admin\System;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Services\System\ClientService;

/**
 * 客户端管理控制器
 */
class Client extends BaseController
{
    /**
     * @title 客户端列表
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, ClientService $service)
    {
        try {
            $filter = [
                'title' => $request->input('title'),
                'app_id' => $request->input('app_id'),
                'status' => $request->input('status'),
            ];

            $page = $request->input('page', 1);
            $pageSize = $request->input('limit', 20);

            $this->data['data'] = $service->getClientList($filter, $page, $pageSize);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 客户端详情
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, ClientService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->getClientById($id);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 添加客户端
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function add(Request $request, ClientService $service)
    {
        try {
            $data = $request->all();
            $this->data['data'] = $service->createClient($data);
            $this->data['message'] = '创建成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 编辑客户端
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Request $request, ClientService $service)
    {
        try {
            $id = $request->input('id');
            $data = $request->all();
            $this->data['data'] = $service->updateClient($id, $data);
            $this->data['message'] = '更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除客户端
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, ClientService $service)
    {
        try {
            $ids = $request->input('ids', []);
            if (is_array($ids) && count($ids) > 0) {
                $count = $service->batchDeleteClients($ids);
                $this->data['data'] = ['count' => $count];
                $this->data['message'] = "删除成功，共删除{$count}条";
            } else {
                $id = $request->input('id');
                $service->deleteClient($id);
                $this->data['message'] = '删除成功';
            }
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 重置密钥
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetSecret(Request $request, ClientService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->resetSecret($id);
            $this->data['message'] = '密钥重置成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 重置凭证
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetCredentials(Request $request, ClientService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->resetCredentials($id);
            $this->data['message'] = '凭证重置成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 激活客户端
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function activate(Request $request, ClientService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $count = $service->batchUpdateStatus($ids, 1);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "激活成功，共激活{$count}条";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 停用客户端
     *
     * @param Request $request
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function deactivate(Request $request, ClientService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $count = $service->batchUpdateStatus($ids, 0);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "停用成功，共停用{$count}条";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 客户端统计
     *
     * @param ClientService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(ClientService $service)
    {
        try {
            $this->data['data'] = $service->getStatistics();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }
}
