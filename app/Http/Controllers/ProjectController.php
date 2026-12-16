<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Gate;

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

    /**
     * Удаление проекта (только admin и product owner — Gate manage-projects).
     */
    public function destroy(Project $project)
    {
        if (! Gate::allows('manage-projects')) {
            return redirect()->route('error')
                ->with('error', 'У вас нет прав на удаление проектов.');
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Проект удалён.');
    }
}
