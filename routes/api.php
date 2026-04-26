<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Route::post('tasks', [TaskController::class,'store']);

// Route::get('tasks', [TaskController::class,'index']);

// Route::put('tasks/{id}', [TaskController::class,'update']);

// Route::delete('tasks/{id}', [TaskController::class,'destroy']);

Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){

Route::apiResource('tasks', TaskController::class);
Route::get('task/{id}/user', [TaskController::class, 'getTaskUser']);
Route::get('task/ordered', [TaskController::class, 'getTasksByPriority']);

Route::post('task/{id}/favourite', [TaskController::class, 'addToFavourites']);
Route::delete('task/{id}/favourite', [TaskController::class, 'removeFromFavourites']);
Route::get('task/favourite', [TaskController::class, 'getFavouriteTasks']);

Route::get('user', [UserController::class, 'getUser']);

Route::apiResource('profile', ProfileController::class);

Route::get('user/{id}/profile', [UserController::class, 'getProfile']);
Route::get('user/{id}/tasks', [UserController::class, 'getUserTasks']);

Route::get('task/all', [TaskController::class, 'getAllTasks'])->middleware('CheckUser');


Route::post('tasks/{taskId}/categories', [TaskController::class, 'addCategoriesToTask']);
Route::get('tasks/{taskId}/categories', [TaskController::class, 'getTasksCategories']);
Route::get('categories/{categoryId}/tasks', [TaskController::class, 'getCategoryTasks']);
});




