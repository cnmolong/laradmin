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
use App\Services\System\ConfigService;

/**
 * 系统配置控制器
 */
class Setting extends BaseController
{
    /**
     * @title 获取配置列表
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, ConfigService $service)
    {
        try {
            $filter = [];
            if ($request->filled('group_name')) {
                $filter['group'] = $request->input('group_name');
            }

            $this->data['data'] = $service->getConfigList($filter);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 获取配置详情
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, ConfigService $service)
    {
        try {
            $id = $request->input('id');
            $this->data['data'] = $service->getConfigById($id);
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 创建配置
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function add(Request $request, ConfigService $service)
    {
        try {
            $data = $request->all();
            $this->data['data'] = $service->createConfig($data);
            $this->data['message'] = '创建成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 更新配置
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Request $request, ConfigService $service)
    {
        try {
            $id = $request->input('id');
            $data = $request->only(['title', 'name', 'values', 'type', 'group', 'remark', 'sort', 'option']);

            $this->data['data'] = $service->updateConfig($id, $data);
            $this->data['message'] = '更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 保存设置
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function save(Request $request, ConfigService $service)
    {
        try {
            $data = $request->all();
            $service->setValues($data);
            $this->data['message'] = '保存成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 删除配置
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, ConfigService $service)
    {
        try {
            $id = $request->input('id');
            $service->deleteConfig($id);
            $this->data['message'] = '删除成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 批量删除配置
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchDelete(Request $request, ConfigService $service)
    {
        try {
            $ids = $request->input('ids', []);
            $count = $service->batchDeleteConfigs($ids);
            $this->data['data'] = ['count' => $count];
            $this->data['message'] = "删除成功，共删除{$count}条";
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 获取配置字段（用于表单）
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function fields(Request $request, ConfigService $service)
    {
        try {
            $group = $request->input('group_name');
            $this->data['data'] = $service->getConfigFields($group);
        } catch (\Throwable $th) {
            $this->data['code'] = 0;
            $this->data['message'] = $th->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 获取配置分组列表
     *
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function groups(ConfigService $service)
    {
        try {
            $this->data['data'] = $service->getGroupList();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 获取配置类型列表
     *
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function types(ConfigService $service)
    {
        try {
            $this->data['data'] = $service->getTypeList();
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 批量更新排序
     *
     * @param Request $request
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchSort(Request $request, ConfigService $service)
    {
        try {
            $data = $request->input('list', []);
            $service->batchSortConfigs($data);
            $this->data['message'] = '排序更新成功';
        } catch (\Exception $e) {
            $this->data['code'] = 0;
            $this->data['message'] = $e->getMessage();
        }

        return response()->json($this->data);
    }

    /**
     * @title 配置统计
     *
     * @param ConfigService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(ConfigService $service)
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
