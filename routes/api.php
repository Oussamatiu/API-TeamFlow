<?php

use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\WorkspacesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', [AuthController::class , 'user'])->middleware('auth:sanctum');

Route::post('/register', [AuthController::class , 'register']);
Route::post('/login', [AuthController::class , 'login']);
Route::post('/logout', [AuthController::class , 'logout'])->middleware('auth:sanctum');
Route::resource('/workspaces', WorkspacesController::class)->middleware('auth:sanctum');
Route::post('/workspaces/{workspace}/projects', [ProjectController::class, 'store'])->middleware('auth:sanctum');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->middleware('auth:sanctum');

