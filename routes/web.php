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
Route::get('/tasks/{task}', [TaskController::class, 'show'])->whereNumber('task');
Route::get('/labels/{label}', [LabelController::class, 'show'])->whereNumber('label');
