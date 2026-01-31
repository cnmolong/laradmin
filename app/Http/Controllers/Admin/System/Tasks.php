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
use App\Services\System\TasksService;

/**
 * 系统任务控制器
 */
class Tasks extends BaseController {

	/**
	 * @title 任务列表
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request, TasksService $service) {
		try {
			$this->data['data'] = $service->getDataList($request);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 添加任务
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function add(Request $request, TasksService $service) {
		try {
			$this->data['data'] = $service->create($request->all());
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 编辑任务
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function edit(Request $request, TasksService $service) {
		try {
			$this->data['data'] = $service->update($request->all());
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 删除任务
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function delete(Request $request, TasksService $service) {
		try {
			$this->data['data'] = $service->delete($request->all());
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 任务详情
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function detail(Request $request, TasksService $service) {
		try {
			$this->data['data'] = $service->getDetail($request->input('id'));
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 批量删除任务
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function batchDelete(Request $request, TasksService $service) {
		try {
			$ids = $request->input('ids', []);
			$this->data['data'] = [
				'count' => $service->batchDelete($ids),
			];
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 更新任务状态
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function updateStatus(Request $request, TasksService $service) {
		try {
			$id = $request->input('id');
			$status = $request->input('status');
			$this->data['data'] = $service->updateStatus($id, $status);
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}

	/**
	 * @title 任务统计信息
	 *
	 * @param Request $request
	 * @param TasksService $service
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function statistics(Request $request, TasksService $service) {
		try {
			$this->data['data'] = $service->getStatistics();
		} catch (\Exception $e) {
			$this->data['code'] = 0;
			$this->data['message'] = $e->getMessage();
		}

		return response()->json($this->data);
	}
}
