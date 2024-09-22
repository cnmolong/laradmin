<?php
// +----------------------------------------------------------------------
// | SentCMS [ WE CAN DO IT JUST THINK IT ]
// +----------------------------------------------------------------------
// | Copyright (c) 2024 http://www.tensent.cn All rights reserved.
// +----------------------------------------------------------------------
// | Author: molong <molong@tensent.cn> <http://www.tensent.cn>
// +----------------------------------------------------------------------
use Illuminate\Support\Facades\Route;
use Modules\Wechat\Controllers\Api\Index;

Route::name('wechat.')->prefix('wechat')->middleware(['auth.check:api'])->group(function () {
	Route::get('oauth', [Index::class, 'oauth']);
	Route::get('serve', [Index::class, 'serve']);
	Route::get('jssdk', [Index::class, 'jssdk']);
});
