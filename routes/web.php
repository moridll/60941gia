<?php

use App\Http\Controllers\LabelController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Публичные маршруты (без аутентификации)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello world!']);
});

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/authenticate', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);
// GET-вариант, чтобы выход работал и по прямой ссылке в браузере
Route::get('/logout', [LoginController::class, 'logout']);

// Ошибки авторизации (Gate)
Route::get('/error', function () {
    return view('error');
})->name('error');

// Защищённые маршруты: только для аутентифицированных пользователей
Route::middleware('auth')->group(function () {
    // Один-ко-многим: Project -> Sprint
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->whereNumber('project');
    Route::get('/projects/destroy/{project}', [ProjectController::class, 'destroy'])->whereNumber('project');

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
});
