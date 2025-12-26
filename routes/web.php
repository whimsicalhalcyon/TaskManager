<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PageController::class, 'welcome'])->name('welcome');
Route::get('/register', [\App\Http\Controllers\PageController::class, 'register'])->name('register');
Route::get('/authorization', [\App\Http\Controllers\PageController::class, 'authorization'])->name('authorization');
Route::get('/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('logout');

Route::post('/reg', [\App\Http\Controllers\UserController::class, 'reg'])->name('reg');
Route::post('/auth', [\App\Http\Controllers\UserController::class, 'auth'])->name('auth');

Route::group(['middleware'=>['auth','manager']], function () {
    Route::get('/project/index', [\App\Http\Controllers\ProjectController::class, 'index'])->name('manager.project.index');
    Route::post('/project/store', [\App\Http\Controllers\ProjectController::class, 'store'])->name('manager.project.store');
    Route::put('/manager/project/update{project}', [\App\Http\Controllers\ProjectController::class, 'update'])->name('manager.project.update');
    Route::delete('/manager/project/delete{project}', [\App\Http\Controllers\ProjectController::class, 'destroy'])->name('manager.project.destroy');
    Route::get('/project/{project}/tasks', [\App\Http\Controllers\TaskController::class, 'index'])->name('manager.task.index');
    Route::post('/task/store', [\App\Http\Controllers\TaskController::class, 'store'])->name('manager.task.store');
    Route::put('/task/update{task}', [\App\Http\Controllers\TaskController::class, 'update'])->name('manager.task.update');
    Route::delete('/task/delete{task}', [\App\Http\Controllers\TaskController::class, 'destroy'])->name('manager.task.destroy');
    Route::get('/task/sorted', [\App\Http\Controllers\TaskController::class, 'sorted'])->name('manager.task.sorted');
});

Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/user/index', [\App\Http\Controllers\UserController::class, 'index'])->name('admin.user.index');
    Route::post('/user/store', [\App\Http\Controllers\UserController::class, 'store'])->name('admin.user.store');
    Route::put('/user/update{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('admin.user.update');
    Route::delete('/user/delete{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('admin.user.destroy');
    Route::get('/dashboard', [\App\Http\Controllers\PageController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/user/sorted', [\App\Http\Controllers\UserController::class, 'sorted'])->name('admin.user.sorted');
});

Route::group(['middleware' => ['auth', 'user']], function () {
    Route::get('/user/my', [\App\Http\Controllers\TaskController::class, 'show'])->name('user.my');
    Route::put('/user/my/update{task}', [\App\Http\Controllers\TaskController::class, 'updateUser'])->name('user.task.update');
    Route::post('/user/comment/store', [\App\Http\Controllers\CommentController::class, 'store'])->name('user.comment.store');
    Route::delete('/user/comment/delete{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('user.comment.destroy');
    Route::get('/user/history', [\App\Http\Controllers\LogsController::class, 'history'])->name('user.history');
});

