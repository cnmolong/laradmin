<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Http\Controllers\Admin\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Services\Auth\MenuService;

/**
 * 权限节点控制器
 */
class Menu extends BaseController
{
	/**
	 * @title 权限节点列表
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request, MenuService $service)
	{
		try {
			$this->data['data'] = $service->getDataList($request);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 权限节点树形结构
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function tree(Request $request, MenuService $service)
	{
		try {
			$map = [];
			if ($request->filled('status')) {
				$map['status'] = $request->input('status');
			}
			if ($request->filled('type')) {
				$map['type'] = $request->input('type');
			}
			$this->data['data'] = $service->getTree($map);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 权限节点详情
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function detail(Request $request, MenuService $service)
	{
		try {
			$id = $request->input('id');
			$this->data['data'] = $service->getDetail($id);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 获取我的权限节点
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function my(Request $request, MenuService $service)
	{
		try {
			$this->data['data'] = $service->getMyMenuList($request);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 添加权限节点
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function add(Request $request, MenuService $service)
	{
		try {
			$this->data['data'] = $service->create($request);
			$this->data['message'] = '创建成功';
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 修改权限节点
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function edit(Request $request, MenuService $service)
	{
		try {
			$this->data['data'] = $service->update($request);
			$this->data['message'] = '更新成功';
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 删除权限节点
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function delete(Request $request, MenuService $service)
	{
		try {
			$this->data['data'] = $service->delete($request);
			$this->data['message'] = '删除成功';
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 批量删除权限节点
	 *
	 * @param Request $request
	 * @param MenuService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function batchDelete(Request $request, MenuService $service)
	{
		try {
			$ids = $request->input('ids', []);
			$request->merge(['ids' => $ids]);
			$service->delete($request);
			$this->data['data'] = ['count' => count($ids)];
			$this->data['message'] = "删除成功，共删除" . count($ids) . "条";
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}
}
