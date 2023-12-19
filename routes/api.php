<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectsController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\StorageController;
use App\Http\Controllers\Api\UtilitiesController;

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
// open api mobile
Route::group(['prefix' => 'mobile'], function () {
    Route::post('/login', [AuthController::class, 'login_mobile']);
    Route::get('/dashboard/{id_user}/{role}', [DashboardController::class, 'index']);
    Route::get('/projects/{id_user}/{role}', [DashboardController::class, 'get_projects']);
    Route::get('/notifications/{id_user}/{role}', [DashboardController::class, 'get_notifications']);
    Route::get('/project/{id_user}/{role}', [ProjectsController::class, 'get_project']);
    Route::get('/project_detail/{id}', [ProjectsController::class, 'detail_project']);
    Route::post('/project/upload/{id}', [ProjectsController::class, 'upload_project']);
    Route::get('/attachment/{type}/{system_id}/{milestone}/{file}', [DashboardController::class, 'attachment']);
    Route::post('/attachment/{type}/{system_id}/{milestone}', [DashboardController::class, 'up_attachment']);
    Route::delete('/attachment/{type}/{system_id}/{milestone}/{file}', [DashboardController::class, 'attachment_delete']);
});

// Route::group(['prefix' => 'utilities'], function () {
//     Route::get('/reset-data', [UtilitiesController::class, 'reset_data']);
//     Route::get('/default-column', [UtilitiesController::class, 'default_column']);
//     Route::get('/default-task', [UtilitiesController::class, 'default_task']);
// });


Route::group(['prefix' => 'storage'], function () {
    Route::get('/info', [StorageController::class, 'info']);
    Route::get('/', [StorageController::class, 'get_data']);
    Route::get('/projects', [StorageController::class, 'projects']);
    Route::get('/detail_task', [StorageController::class, 'detail_task']);

});

/** Auth Sanctum Routes **/
Route::post('/login', [AuthController::class, 'login']);
Route::get('/task/detail/{id}', [TaskController::class, 'detail']);

/** api secure routes with sanctum middleware (auth:sanctum) **/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    /** User **/
    Route::group(['prefix' => 'user'], function () {
        Route::get('/admin/list', [UserController::class, 'admin']);
        Route::post('/admin/add', [UserController::class, 'admin_add']);
        Route::delete('/admin/delete/{id}', [UserController::class, 'admin_delete']);
        Route::get('/{id}', [UserController::class, 'index']);
        Route::post('/save/{id}', [UserController::class, 'save']);
        Route::post('/change-password/{id}', [UserController::class, 'change_pass']);
    });
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard']);
    });
    Route::group(['prefix' => 'projects'], function () {
        Route::get('/', [ProjectsController::class, 'index']);
        Route::get('/list', [ProjectsController::class, 'list']);
        Route::get('/logs', [ProjectsController::class, 'logs']);
        Route::get('/template', [ProjectsController::class, 'get_template']);
        Route::post('/template', [ProjectsController::class, 'save_template']);
        Route::post('/new_template', [ProjectsController::class, 'new_template']);
        Route::delete('/template', [ProjectsController::class, 'delete_template']);
        Route::get('/column', [ProjectsController::class, 'column']);
        Route::post('/column', [ProjectsController::class, 'add_column']);
        Route::delete('/column', [ProjectsController::class, 'delete_column']);
        Route::put('/column', [ProjectsController::class, 'update_column']);
        Route::put('/column/up', [ProjectsController::class, 'move_up_column']);
        Route::put('/column/down', [ProjectsController::class, 'move_down_column']);
        Route::post('/import', [ProjectsController::class, 'import_data']);
        Route::get('/add', [ProjectsController::class, 'add']);
        Route::get('/update', [ProjectsController::class, 'update']);
        Route::get('/delete', [ProjectsController::class, 'delete']);
        Route::get('/status', [ProjectsController::class, 'status']);
        Route::get('/tp', [ProjectsController::class, 'tp']);
        Route::get('/project_type', [ProjectsController::class, 'project_type']);
        Route::get('/achievement', [ProjectsController::class, 'achievement']);
        Route::get('/acceptance', [ProjectsController::class, 'acceptance']);
        Route::post('/filter', [ProjectsController::class, 'filter']);
        Route::post('/save_filter', [ProjectsController::class, 'save_filter']);

    });
    Route::group(['prefix' => 'subcon'], function () {
        Route::get('/', [UserController::class, 'subcon']);
        Route::post('/', [UserController::class, 'save_subcon']);
    });
    Route::group(['prefix' => 'task'], function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::get('/activities', [TaskController::class, 'activities']);
        Route::post('/accept', [TaskController::class, 'accept']);
        Route::post('/decline', [TaskController::class, 'decline']);
        Route::post('/update_plan', [TaskController::class, 'update_plan']);
        Route::post('/update_task', [TaskController::class, 'update_task']);
        Route::post('/upload-task-attachment', [TaskController::class, 'upload_attachment']);
    });
    
    // Route::group(['prefix' => 'storage'], function(){
    //     Route::get('/projects', [StorageController::class, 'projects']);
    // });
});