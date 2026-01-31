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
use App\Services\System\DictService;

/**
 * 字典管理控制器
 */
class Dict extends BaseController
{
    /**
     * @title 字典列表
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function all(Request $request, DictService $service)
    {
        try {
            $this->data['data'] = $service->getAllDicts();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 字典列表
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function lists(Request $request, DictService $service)
    {
        try {
            $filter = [
                'title' => $request->input('title'),
                'group_name' => $request->input('group_name'),
                'group_id' => $request->input('group_id'),
                'status' => $request->input('status'),
            ];

            $page = $request->input('page', 1);
            $pageSize = $request->input('limit', 20);

            $this->data['data'] = $service->getDictList($filter, $page, $pageSize);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 字典分组列表
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function category(Request $request, DictService $service)
    {
        try {
            $filter = [
                'title' => $request->input('title'),
                'name' => $request->input('name'),
                'status' => $request->input('status'),
            ];

            $page = $request->input('page', 0);
            $pageSize = $request->input('limit', 20);

            $this->data['data'] = $service->getGroupList($filter, $page, $pageSize);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 字典分组树形结构
     *
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function tree(DictService $service)
    {
        try {
            $this->data['data'] = $service->getGroupTree();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 添加字典
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function add(Request $request, DictService $service)
    {
        try {
            $data = $request->all();
            $this->data['data'] = $service->createDict($data);
            $this->data['message'] = '创建成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 修改字典
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Request $request, DictService $service)
    {
        try {
            $id = $request->input('id');
            $data = $request->all();
            $this->data['data'] = $service->updateDict($id, $data);
            $this->data['message'] = '更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除字典
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, DictService $service)
    {
        try {
            $ids = $request->input('ids', []);
            if (is_array($ids) && count($ids) > 0) {
                $count = $service->batchDeleteDicts($ids);
                $this->data['data'] = ['count' => $count];
                $this->data['message'] = "删除成功，共删除{$count}条";
            } else {
                $id = $request->input('id');
                $service->deleteDict($id);
                $this->data['message'] = '删除成功';
            }
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 添加字典分类
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function addcate(Request $request, DictService $service)
    {
        try {
            $data = $request->all();
            $this->data['data'] = $service->createGroup($data);
            $this->data['message'] = '创建成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 修改字典分类
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function editcate(Request $request, DictService $service)
    {
        try {
            $id = $request->input('id');
            $data = $request->all();
            $this->data['data'] = $service->updateGroup($id, $data);
            $this->data['message'] = '更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除字典分类
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function deletecate(Request $request, DictService $service)
    {
        try {
            $ids = $request->input('ids', []);
            if (is_array($ids) && count($ids) > 0) {
                $count = $service->batchDeleteGroups($ids);
                $this->data['data'] = ['count' => $count];
                $this->data['message'] = "删除成功，共删除{$count}条";
            } else {
                $id = $request->input('id');
                $service->deleteGroup($id);
                $this->data['message'] = '删除成功';
            }
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 字典统计
     *
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(DictService $service)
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
     * @title 批量更新字典状态
     *
     * @param Request $request
     * @param DictService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchUpdateStatus(Request $request, DictService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $status = $request->input('status', 1);
            $count = $service->batchUpdateDictStatus($ids, $status);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "更新成功，共更新{$count}条";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }
}
