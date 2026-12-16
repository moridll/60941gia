<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Вывод всех проектов.
     */
    public function index()
    {
        $projects = Project::with('owner')->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Вывод одного проекта и связанных с ним спринтов (один-ко-многим).
     */
    public function show(Project $project)
    {
        $project->load(['owner', 'sprints']);

        return view('projects.show', compact('project'));
    }
}
