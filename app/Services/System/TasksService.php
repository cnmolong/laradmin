<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace App\Services\System;

use App\Models\System\Tasks;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * 系统任务服务类
 */
class TasksService {

	/**
	 * 获取任务列表
	 */
	public function getDataList($request) {
		$map = [];

		if ($request->filled('title')) {
			$map[] = ['title', 'like', '%' . $request->input('title') . '%'];
		}
		if ($request->filled('type')) {
			$map[] = ['type', '=', $request->input('type')];
		}
		if ($request->filled('status')) {
			$map[] = ['status', '=', $request->input('status')];
		}
		if ($request->filled('user_id')) {
			$map[] = ['user_id', '=', $request->input('user_id')];
		}
		if ($request->filled('is_my')) {
			$user = auth('admin')->user();
			$map[] = ['user_id', '=', $user->uid];
		}

		$query = Tasks::with(['user:nickname,username,uid'])->where($map)->orderBy('id', 'desc');

		if ($request->filled('page')) {
			$data = [
				'total' => $query->count(),
				'page' => $request->input('page', 1),
				'data' => $query->offset($request->input('offset', 0))
					->limit($request->input('limit', 10))
					->get()
					->append(['url']),
			];
		} else {
			$data = $query->get()->append(['url']);
		}

		return $data;
	}

	/**
	 * 创建任务
	 */
	public function create($data) {
		$validator = Validator::make($data, [
			'title' => 'required|string|max:255',
			'type' => 'required|in:import,export',
			'file' => 'nullable|string|max:500',
			'status' => 'nullable|integer|in:0,1,2',
		], [
			'title.required' => '请输入任务标题',
			'title.max' => '任务标题不能超过255个字符',
			'type.required' => '请选择任务类型',
			'type.in' => '任务类型必须是import或export',
			'file.max' => '文件路径不能超过500个字符',
			'status.in' => '任务状态必须是0、1或2',
		]);

		if ($validator->fails()) {
			throw new \Exception($validator->errors()->first());
		}

		$task = new Tasks();
		$task->type = $data['type'];
		$task->title = $data['title'];
		$task->file = $data['file'] ?? '';
		$task->status = $data['status'] ?? 0;
		$task->user_id = auth('admin')->user()->uid;

		$task->save();

		return $task->load('user:nickname,username,uid');
	}

	/**
	 * 更新任务
	 */
	public function update($data) {
		$validator = Validator::make($data, [
			'id' => 'required|integer',
			'title' => 'nullable|string|max:255',
			'type' => 'nullable|in:import,export',
			'file' => 'nullable|string|max:500',
			'status' => 'nullable|integer|in:0,1,2',
		], [
			'id.required' => '任务ID不能为空',
			'id.integer' => '任务ID必须是整数',
			'title.max' => '任务标题不能超过255个字符',
			'type.in' => '任务类型必须是import或export',
			'file.max' => '文件路径不能超过500个字符',
			'status.in' => '任务状态必须是0、1或2',
		]);

		if ($validator->fails()) {
			throw new \Exception($validator->errors()->first());
		}

		$task = Tasks::where('id', $data['id'])->first();

		if (!$task) {
			throw new \Exception('任务不存在');
		}

		if (isset($data['title'])) {
			$task->title = $data['title'];
		}
		if (isset($data['type']) && in_array($data['type'], ['import', 'export'])) {
			$task->type = $data['type'];
		}
		if (isset($data['file'])) {
			$task->file = $data['file'];
		}
		if (isset($data['status'])) {
			$task->status = $data['status'];
		}

		$task->save();

		return $task->load('user:nickname,username,uid');
	}

	/**
	 * 删除任务
	 */
	public function delete($data) {
		$validator = Validator::make($data, [
			'id' => 'required|integer',
		], [
			'id.required' => '任务ID不能为空',
			'id.integer' => '任务ID必须是整数',
		]);

		if ($validator->fails()) {
			throw new \Exception($validator->errors()->first());
		}

		$task = Tasks::where('id', $data['id'])->first();

		if (!$task) {
			throw new \Exception('任务不存在');
		}

		if ($this->isProcessing($task)) {
			throw new \Exception('该任务正在执行中，无法删除');
		}

		if ($task->file && Storage::disk('public')->exists($task->file)) {
			Storage::disk('public')->delete($task->file);
		}

		$task->delete();

		return $task;
	}

	/**
	 * 获取任务详情
	 */
	public function getDetail($id) {
		$task = Tasks::with(['user:nickname,username,uid'])->where('id', $id)->first();

		if (!$task) {
			throw new \Exception('任务不存在');
		}

		return $task->append(['url']);
	}

	/**
	 * 批量删除任务
	 */
	public function batchDelete($ids) {
		$tasks = Tasks::whereIn('id', $ids)->get();

		foreach ($tasks as $task) {
			if ($this->isProcessing($task)) {
				throw new \Exception("任务ID: {$task->id} 正在执行中，无法删除");
			}

			if ($task->file && Storage::disk('public')->exists($task->file)) {
				Storage::disk('public')->delete($task->file);
			}
		}

		Tasks::whereIn('id', $ids)->delete();

		return count($tasks);
	}

	/**
	 * 更新任务状态
	 */
	public function updateStatus($id, $status) {
		$validator = Validator::make(['id' => $id, 'status' => $status], [
			'id' => 'required|integer',
			'status' => 'required|integer|in:0,1,2',
		], [
			'id.required' => '任务ID不能为空',
			'status.required' => '状态不能为空',
			'status.in' => '状态必须是0、1或2',
		]);

		if ($validator->fails()) {
			throw new \Exception($validator->errors()->first());
		}

		$task = Tasks::where('id', $id)->first();

		if (!$task) {
			throw new \Exception('任务不存在');
		}

		$task->status = $status;
		$task->save();

		return $task;
	}

	/**
	 * 获取任务统计信息
	 */
	public function getStatistics() {
		$total = Tasks::count();
		$processing = Tasks::where('status', 0)->count();
		$completed = Tasks::where('status', 1)->count();
		$failed = Tasks::where('status', 2)->count();
		$import = Tasks::where('type', 'import')->count();
		$export = Tasks::where('type', 'export')->count();

		return [
			'total' => $total,
			'processing' => $processing,
			'completed' => $completed,
			'failed' => $failed,
			'import' => $import,
			'export' => $export,
		];
	}
}
