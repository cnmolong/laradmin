<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
namespace Modules\Member\Services;

use Modules\Member\Models\Member;

class MemberService {

	/**
	 * @title 获取会员列表
	 *
	 * @param [type] $request
	 * @return void
	 */
	public function getDataList($request){
		$map = [];

		if ($request->filled('username')) {
			$map[] = ['username', 'like', '%' . $request->input('username') . '%'];
		}
		if ($request->filled('mobile')) {
			$map[] = ['mobile', 'like', '%' . $request->input('mobile') . '%'];
		}
		if ($request->filled('email')) {
			$map[] = ['email', 'like', '%' . $request->input('email') . '%'];
		}

		$query = Member::with(['social'])->where($map)->orderBy('uid', 'desc');

		$data = [
			'total' => $query->count(),
			'page' => $request->input('page', 1),
			'data' => $query->offset($request->input('offset', 0))->limit($request->input('limit', 10))->get(),
		];
		return $data;
	}

	/**
	 * @title 创建用户
	 *
	 * @param [type] $request
	 * @return void
	 */
	public function create($request){
		$request->validate([
			'username' => 'required|unique:member'
		]);

		$data = [
			'username' => $request->input('username'),
			'nickname' => $request->input('nickname'),
			'password' => $request->input('password', ''),
		];

		$member = Member::create($data);
		return $member;
	}

	/**
	 * @title 更新用户
	 *
	 * @param [type] $request
	 * @return void
	 */
	public function update($request){
		$request->validate([
			'username' => 'required|unique:member,username,'.$request->input('uid').',uid',
		]);
		try {
			$members = Member::findOrFail($request->input('uid'));
		} catch (\Throwable $th) {
			throw new \Exception("用户不存在！", 1);
		}
		$data = [
			'username' => $request->input('username'),
			'nickname' => $request->input('nickname'),
			'password' => $request->input('password', ''),
		];

		$members->update($data);

		return $members;
	}

	public function delete($request){
		if(!$request->filled('uid')){
			throw new \Exception("非法操作！", 1);
		}

		try {
			$mebers = Member::findOrFail($request->input('uid'));
		} catch (\Throwable $th) {
			throw new \Exception("会员不存在！", 1);
		}
		$mebers->delete();
	}
}
