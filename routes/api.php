<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::prefix('tasks')->group(function () {
    Route::get('filters', [TaskController::class, 'filters']);
    Route::get('count', [TaskController::class, 'count']);
});

Route::apiResource('tasks', TaskController::class);
