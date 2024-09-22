<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
use Illuminate\Support\Facades\Route;
use Modules\Member\Controllers\MemberController;

Route::post('/member/login', [Modules\Member\Controllers\Api\Login::class, 'index'])->name('member.login');
Route::post('/member/register', [Modules\Member\Controllers\Api\Login::class, 'register'])->name('member.register');

Route::name('member.')->prefix('member')->middleware(['auth.check:api'])->group(function () {
	Route::get('/user', [Modules\Member\Controllers\Api\Login::class, 'user'])->name('user');
	Route::post('/logout', [Modules\Member\Controllers\Api\Login::class, 'logout'])->name('logout');
});
