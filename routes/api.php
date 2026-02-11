<?php

use App\Http\Controllers\TasksController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// I am sure /api/ prefix can be defined somewhere but not a Laravel expert.
Route::get(' /api/tasks', [TasksController::class, 'show']);
Route::post(' /api/tasks', [TasksController::class, 'create']);

Route::post(' /api/login', function (Request $request) {
    $token = $request->user()->createToken($request->token_name);

    return ['token' => $token->plainTextToken];
});
