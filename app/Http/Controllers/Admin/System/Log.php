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
use App\Services\System\LogService;

/**
 * 系统日志控制器
 */
class Log extends BaseController
{
    /**
     * @title 日志列表
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, LogService $service)
    {
        try {
            $this->data['data'] = $service->getLogList($request);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 我的日志列表
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function my(Request $request, LogService $service)
    {
        try {
            $request->merge(['is_my' => 1]);
            $this->data['data'] = $service->getLogList($request);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 日志详情
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, LogService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->getLogById($id);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除日志
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, LogService $service)
    {
        try {
            $ids = $request->input('ids', []);
            if (is_array($ids) && count($ids) > 0) {
                $count = $service->batchDeleteLogs($ids);
                $this->data['message'] = "删除成功，共删除{$count}条";
            } else {
                $id = $request->input('id');
                $service->deleteLog($id);
                $this->data['message'] = '删除成功';
            }
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 清理旧日志
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function clear(Request $request, LogService $service)
    {
        try {
            $days = $request->input('days', 30);
            $count = $service->clearOldLogs($days);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "清理成功，共删除{$count}条日志";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 日志统计
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(Request $request, LogService $service)
    {
        try {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $this->data['data'] = $service->getStatistics($startDate, $endDate);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 日志趋势分析
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function trend(Request $request, LogService $service)
    {
        try {
            $days = $request->input('days', 7);
            $this->data['data'] = $service->getTrendData($days);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 日志热力图数据
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function heatmap(Request $request, LogService $service)
    {
        try {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $this->data['data'] = $service->getHeatmapData($startDate, $endDate);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 请求方法统计
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function methods(Request $request, LogService $service)
    {
        try {
            $this->data['data'] = $service->getMethodStatistics();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 导出日志
     * @param Request $request
     * @param LogService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function export(Request $request, LogService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $this->data['data'] = $service->exportLogs($ids);
            $this->data['message'] = '导出成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }
}
