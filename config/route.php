<?php

/**
 * This file is part of webman.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    walkor<walkor@workerman.net>
 * @copyright walkor<walkor@workerman.net>
 * @link      http://www.workerman.net/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

use Webman\Route;


//默认首页
Route::any('/', function ($request) {
    return view('index/view', ['name' => '默认首页']);
});

Route::group('/api', function () {
    //测试
    Route::any('/test', [app\controller\Api\IndexController::class, 'test']);
    Route::any('/index', [app\controller\Api\IndexController::class, 'index']);
    Route::any('/json', [app\controller\Api\IndexController::class, 'json']);
})->middleware([app\middleware\CrossDomain::class]);

//luckysheet相关api
Route::group('/luckysheet', function () {
    Route::post('/load', [app\controller\Api\LuckysheetController::class, 'load']);
    Route::get('/load', [app\controller\Api\LuckysheetController::class, 'load']);
    Route::post('/updateImg', [app\controller\Api\LuckysheetController::class, 'updateImg']);
    Route::post('/loadsheet', [app\controller\Api\LuckysheetController::class, 'loadsheet']);
})->middleware([app\middleware\CrossDomain::class]);

//请求不存在的url返回信息
Route::fallback(function () {
    return json(['code' => 404, 'msg' => '404 not found']);
});

Route::disableDefaultRoute();
