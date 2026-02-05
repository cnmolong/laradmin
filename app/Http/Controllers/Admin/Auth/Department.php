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
use App\Services\Auth\DepartmentService;

/**
 * 部门管理控制器
 */
class Department extends BaseController
{
	/**
	 * @title 部门列表
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request, DepartmentService $service)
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
	 * @title 部门树形结构
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function tree(Request $request, DepartmentService $service)
	{
		try {
			$map = [];
			if ($request->filled('status')) {
				$map['status'] = $request->input('status');
			}
			$this->data['data'] = $service->getTree($map);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 部门详情
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function detail(Request $request, DepartmentService $service)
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
	 * @title 添加部门
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function add(Request $request, DepartmentService $service)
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
	 * @title 修改部门
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function edit(Request $request, DepartmentService $service)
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
	 * @title 删除部门
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function delete(Request $request, DepartmentService $service)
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
	 * @title 批量删除部门
	 *
	 * @param Request $request
	 * @param DepartmentService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function batchDelete(Request $request, DepartmentService $service)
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
