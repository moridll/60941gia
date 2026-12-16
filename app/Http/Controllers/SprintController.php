<?php

namespace App\Http\Controllers;

use App\Models\Sprint;

class SprintController extends Controller
{
    /**
     * Вывод всех спринтов.
     */
    public function index()
    {
        $sprints = Sprint::with('project')->get();

        return view('sprints.index', compact('sprints'));
    }

    /**
     * Вывод одного спринта и связанных с ним задач (один-ко-многим).
     */
    public function show(Sprint $sprint)
    {
        $sprint->load(['project', 'tasks.status', 'tasks.assignee']);

        return view('sprints.show', compact('sprint'));
    }
}
