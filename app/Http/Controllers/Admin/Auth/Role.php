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
use App\Services\Auth\RoleService;

/**
 * 角色管理控制器
 */
class Role extends BaseController
{
	/**
	 * @title 角色列表
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request, RoleService $service)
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
	 * @title 角色详情
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function detail(Request $request, RoleService $service)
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
	 * @title 添加角色
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function add(Request $request, RoleService $service)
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
	 * @title 修改角色
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function edit(Request $request, RoleService $service)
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
	 * @title 删除角色
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function delete(Request $request, RoleService $service)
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
	 * @title 批量删除角色
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function batchDelete(Request $request, RoleService $service)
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

	/**
	 * @title 角色权限
	 *
	 * @param Request $request
	 * @param RoleService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function auth(Request $request, RoleService $service)
	{
		try {
			$this->data['data'] = $service->auth($request);
			$this->data['message'] = '权限分配成功';
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}
}
