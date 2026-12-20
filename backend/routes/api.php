<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Admin\ActivityLogController;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('guest')
    ->name('api.login');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Current authenticated user
    Route::get('/user', function (Request $request) {
        return response()->json([
            'data' => $request->user(),
        ]);
    })->name('api.user');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('api.logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('api.dashboard');

    // Student
    Route::get('/students', [StudentController::class, 'index'])
        ->name('api.students.index');

    Route::get('/students/{id}', [StudentController::class, 'show'])
        ->name('api.students.show');

    // Admin Activity Logs
    Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('can:view-activity-logs')
        ->name('api.admin.activity-logs.index');

});
