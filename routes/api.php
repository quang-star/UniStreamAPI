<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});






Route::post('/login', [App\Http\Controllers\LoginController::class, 'login']);


// Nhung API nen bao mat thi gop vao 1 group va dung middleware
Route::group(['middleware' => 'auth:api'], function () {
    // List API
    Route::get('/list-data', [App\Http\Controllers\DemoAPIController::class, 'list']);
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'listNotification']);
    Route::get('/index', [App\Http\Controllers\UserController::class, 'index']);
    Route::get('/google-live-auth-url', [App\Http\Controllers\UserController::class, 'getGoogleLiveAuthURL']);
     Route::get('/render-token', [App\Http\Controllers\UserController::class, 'renderToken']);
       Route::post('/google-register-live', [App\Http\Controllers\UserController::class, 'googleRegisterLive']);

});

