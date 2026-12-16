<?php

namespace App\Http\Controllers;

use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Вывод одной задачи и связанных с ней меток (многие-ко-многим).
     */
    public function show(Task $task)
    {
        $task->load(['sprint', 'status', 'type', 'assignee', 'creator', 'labels', 'comments.user']);

        return view('tasks.show', compact('task'));
    }
}
