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
use App\Services\Auth\UsersService;

/**
 * 用户管理控制器
 */
class Users extends BaseController
{
	/**
	 * @title 用户列表
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request, UsersService $service)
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
	 * @title 用户详情
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function detail(Request $request, UsersService $service)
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
	 * @title 添加用户
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function add(Request $request, UsersService $service)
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
	 * @title 修改用户
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function edit(Request $request, UsersService $service)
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
	 * @title 删除用户
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function delete(Request $request, UsersService $service)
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
	 * @title 批量删除用户
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function batchDelete(Request $request, UsersService $service)
	{
		try {
			$ids = $request->input('ids', []);
			$result = [];
			foreach ($ids as $id) {
				$request->merge(['id' => $id]);
				$service->delete($request);
				$result[] = $id;
			}
			$this->data['data'] = ['count' => count($result)];
			$this->data['message'] = "删除成功，共删除" . count($result) . "条";
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 修改密码
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function passwd(Request $request, UsersService $service)
	{
		try {
			$this->data['data'] = $service->upPassword($request);
			$this->data['message'] = '密码修改成功';
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 角色分配
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function uprole(Request $request, UsersService $service)
	{
		try {
			$this->data['data'] = $service->uprole($request);
			$this->data['message'] = '角色分配成功';
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 批量更新用户状态
	 *
	 * @param Request $request
	 * @param UsersService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function batchUpdateStatus(Request $request, UsersService $service)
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
