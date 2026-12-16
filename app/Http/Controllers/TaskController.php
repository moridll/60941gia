<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\TaskType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Вывод всех задач с постраничным выводом.
     */
    public function index(Request $request)
    {
        // Количество элементов на странице (из формы пагинации)
        $perPage = (int) $request->input('perpage', 5);
        if (! in_array($perPage, [5, 10, 15, 25], true)) {
            $perPage = 5;
        }

        // withQueryString сохраняет perpage во всех ссылках пагинации
        $tasks = Task::with(['project', 'sprint', 'status'])
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('tasks.index', compact('tasks', 'perPage'));
    }

    /**
     * Вывод одной задачи и связанных с ней меток (многие-ко-многим).
     */
    public function show(Task $task)
    {
        $task->load(['sprint', 'status', 'type', 'assignee', 'creator', 'labels', 'comments.user']);

        return view('tasks.show', compact('task'));
    }

    /**
     * Форма создания задачи.
     */
    public function create()
    {
        $projects = Project::orderBy('id')->get();
        $sprints = Sprint::with('project')->orderBy('id')->get();
        $statuses = TaskStatus::orderBy('position')->get();
        $types = TaskType::orderBy('id')->get();
        $users = User::orderBy('name')->get();

        return view('tasks.create', compact('projects', 'sprints', 'statuses', 'types', 'users'));
    }

    /**
     * Сохранение новой задачи (с валидацией).
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));

        // Автор задаётся автоматически — текущий пользователь, из формы не берём
        $data['creator_id'] = $request->user()->id;

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Задача создана.');
    }

    /**
     * Форма редактирования задачи.
     */
    public function edit(Task $task)
    {
        $projects = Project::orderBy('id')->get();
        $sprints = Sprint::with('project')->orderBy('id')->get();
        $statuses = TaskStatus::orderBy('position')->get();
        $types = TaskType::orderBy('id')->get();
        $users = User::orderBy('name')->get();

        return view('tasks.edit', compact('task', 'projects', 'sprints', 'statuses', 'types', 'users'));
    }

    /**
     * Обновление задачи (с валидацией).
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate($this->rules($request));

        // Автор не меняется при редактировании
        unset($data['creator_id']);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Задача обновлена.');
    }

    /**
     * Удаление задачи (только для администратора — Gate delete-task).
     */
    public function destroy(Task $task)
    {
        if (! Gate::allows('delete-task')) {
            return redirect()->route('error')
                ->with('error', 'У вас нет прав на удаление задач.');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Задача удалена.');
    }

    /**
     * Правила валидации полей формы задачи (общие для store и update).
     */
    private function rules(Request $request): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'sprint_id' => [
                'nullable',
                'integer',
                'exists:sprints,id',
                // Спринт должен принадлежать тому же проекту, что и задача
                function ($attribute, $value, $fail) use ($request) {
                    if (! $value) {
                        return;
                    }
                    $sprint = Sprint::find($value);
                    if ($sprint && (int) $sprint->project_id !== (int) $request->input('project_id')) {
                        $fail('Спринт должен принадлежать тому же проекту, что и задача.');
                    }
                },
            ],
            'status_id' => ['required', 'integer', 'exists:task_statuses,id'],
            'type_id' => ['required', 'integer', 'exists:task_types,id'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            // creator_id не валидируется: автор заполняется автоматически (см. store/update)
            'priority' => ['required', 'integer', 'between:1,4'],
            'story_points' => ['nullable', 'numeric', 'min:0', 'max:9999.9'],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
