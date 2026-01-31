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
use App\Services\System\CrontabService;

/**
 * 系统定时任务控制器
 */
class Crontab extends BaseController
{
    /**
     * @title 定时任务列表
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, CrontabService $service)
    {
        try {
            $filter = [
                'title' => $request->input('title'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
            ];

            $page = $request->input('page', 1);
            $pageSize = $request->input('limit', 20);

            $this->data['data'] = $service->getCrontabList($filter, $page, $pageSize);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 定时任务详情
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, CrontabService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->getCrontabById($id);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 添加定时任务
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function add(Request $request, CrontabService $service)
    {
        try {
            $data = $request->all();
            $this->data['data'] = $service->createCrontab($data);
            $this->data['message'] = '创建成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 更新定时任务
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Request $request, CrontabService $service)
    {
        try {
            $id = $request->input('id');
            $data = $request->all();
            $this->data['data'] = $service->updateCrontab($id, $data);
            $this->data['message'] = '更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除定时任务
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, CrontabService $service)
    {
        try {
            $id = $request->input('id');
            $service->deleteCrontab($id);
            $this->data['message'] = '删除成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 批量删除定时任务
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchDelete(Request $request, CrontabService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $count = $service->batchDeleteCrontabs($ids);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "删除成功，共删除{$count}条";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 批量更新定时任务状态
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchUpdateStatus(Request $request, CrontabService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $status = $request->input('status', 1);
            $count = $service->batchUpdateStatus($ids, $status);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "更新成功，共更新{$count}条";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 更新定时任务状态
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function reload(Request $request, CrontabService $service)
    {
        try {
            $id = $request->input('id');
            $status = $request->input('status', 1);
            $this->data['data'] = $service->updateStatus($id, $status);
            $this->data['message'] = '状态更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 解析Cron表达式
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function parseExpression(Request $request, CrontabService $service)
    {
        try {
            $expression = $request->input('expression');
            $this->data['data'] = [
                'description' => $service->parseCronExpression($expression),
            ];
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 执行定时任务
     *
     * @param Request $request
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(Request $request, CrontabService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = [
                'success' => $service->execute($id),
            ];
            $this->data['message'] = '执行成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 定时任务统计信息
     *
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(CrontabService $service)
    {
        try {
            $this->data['data'] = $service->getStatistics();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 获取任务类型列表
     *
     * @param CrontabService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function types(CrontabService $service)
    {
        try {
            $this->data['data'] = $service->getTypeList();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }
}
