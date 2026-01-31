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
use App\Services\System\AreaService;

/**
 * 地区管理控制器
 */
class Area extends BaseController
{
    /**
     * @title 地区列表
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, AreaService $service)
    {
        try {
            $filter = [
                'title' => $request->input('title'),
                'parent_id' => $request->input('parent_id'),
                'status' => $request->input('status'),
            ];

            $page = $request->input('page', 1);
            $pageSize = $request->input('limit', 20);

            $this->data['data'] = $service->getAreaList($filter, $page, $pageSize);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 地区树形结构
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function tree(Request $request, AreaService $service)
    {
        try {
            $parentId = $request->input('parent_id', 0);
            $this->data['data'] = $service->getAreaTree($parentId);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 子地区列表
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function children(Request $request, AreaService $service)
    {
        try {
            $parentId = $request->input('parent_id', 0);
            $this->data['data'] = $service->getChildren($parentId);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 地区详情
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, AreaService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->getAreaById($id);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 添加地区
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function add(Request $request, AreaService $service)
    {
        try {
            $data = $request->all();
            $this->data['data'] = $service->createArea($data);
            $this->data['message'] = '创建成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 编辑地区
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Request $request, AreaService $service)
    {
        try {
            $id = $request->input('id');
            $data = $request->all();
            $this->data['data'] = $service->updateArea($id, $data);
            $this->data['message'] = '更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除地区
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, AreaService $service)
    {
        try {
            $ids = $request->input('ids', []);
            if (is_array($ids) && count($ids) > 0) {
                $count = $service->batchDeleteAreas($ids);
                $this->data['data'] = ['count' => $count];
                $this->data['message'] = "删除成功，共删除{$count}条";
            } else {
                $id = $request->input('id');
                $service->deleteArea($id);
                $this->data['message'] = '删除成功';
            }
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 地区路径
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function path(Request $request, AreaService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->getAreaPath($id);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 地区统计
     *
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(AreaService $service)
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
     * @title 批量更新地区状态
     *
     * @param Request $request
     * @param AreaService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchUpdateStatus(Request $request, AreaService $service)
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
}
