<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\Api\front\frontCtrl;
use App\Http\Controllers\Api\front\UserController as ApiUserContoller;
use App\Http\Controllers\front\ContactController;
use App\Http\Controllers\front\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    Route::prefix('operator')->group(function () {
        Route::post('login', [AdminController::class, 'login']);
        Route::middleware('auth:api')->group(function () {
        });
    });

    Route::prefix('join')->middleware(ProtectAgainstSpam::class)->group(function () {
        Route::post('individual', [frontCtrl::class, 'individualMembership'])->name('api.join.individual');
        Route::post('corporate', [frontCtrl::class, 'corporateMembership'])->name('api.join.corporate');
    });

    Route::prefix('user')->group(function () {
        Route::post('/', [HomeController::class, 'login']);
        Route::post('password', [HomeController::class, 'recoverPassword']);
        Route::post('reset', [HomeController::class, 'resetPassword']);
        Route::post('fetch-tags', [UserController::class, 'fetchTags'])->name('fetch.tags');
        Route::middleware('auth:api')->group(function () {
            Route::get('logout', [HomeController::class, 'logout']);
            Route::post('updateimage/{userId?}', [frontCtrl::class, 'updateProfilePic'])->name('update.image');
            Route::post('edit', [UserController::class, 'editUser']);
            Route::get('delete/{type}', [UserController::class, 'removeMedia']);
            Route::get('cancel', [UserController::class, 'cancelAccount']);
            Route::post('{id}/contact', [ContactController::class, 'userContact']);
            Route::get('follower-list/{id}', [ApiUserContoller::class, 'followerslist'])->name('api.follower.list');
            Route::get('following-list/{id}', [ApiUserContoller::class, 'followinglist'])->name('api.following.list');
        });
    });
});
