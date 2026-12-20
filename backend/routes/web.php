<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Student Information System API',
        'status' => 'running',
    ]);
});