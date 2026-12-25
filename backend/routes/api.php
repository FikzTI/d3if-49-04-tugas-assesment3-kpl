<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'store'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        $user = $request->user();

        return response()->json([
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'role' => $user->role,
            ],
        ]);
    })->name('api.user');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('api.logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.dashboard');

    Route::get('/students', [StudentController::class, 'index'])->name('api.students.index');
    Route::get('/students/{id}', [StudentController::class, 'show'])->name('api.students.show');

    Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('can:view-activity-logs')
        ->name('api.admin.activity-logs.index');
});
