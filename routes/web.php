<?php

use App\Http\Controllers\LabelController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello world!']);
});

// Один-ко-многим: Project -> Sprint
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{project}', [ProjectController::class, 'show'])->whereNumber('project');

Route::get('/sprints', [SprintController::class, 'index']);
Route::get('/sprints/{sprint}', [SprintController::class, 'show'])->whereNumber('sprint');

// Многие-ко-многим: Task <-> Label
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

// CRUD для задач (таблица tasks имеет внешние ключи)
Route::get('/tasks/create', [TaskController::class, 'create']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/tasks/edit/{task}', [TaskController::class, 'edit'])->whereNumber('task');
Route::post('/tasks/update/{task}', [TaskController::class, 'update'])->whereNumber('task');
Route::get('/tasks/destroy/{task}', [TaskController::class, 'destroy'])->whereNumber('task');

Route::get('/tasks/{task}', [TaskController::class, 'show'])->whereNumber('task');
Route::get('/labels/{label}', [LabelController::class, 'show'])->whereNumber('label');
