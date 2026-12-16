{{--
    Общая форма задачи (для создания и редактирования).
    Передаёт: $task (nullable), $projects, $sprints, $statuses, $types, $users, $action.
--}}
@php($task = $task ?? null)

<form method="POST" action="{{ $action }}">
    @csrf

    @if ($errors->any())
        <p><strong>Исправьте ошибки:</strong></p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <hr>
    @endif

    <p>
        <label for="title">Заголовок:</label><br>
        <input type="text" id="title" name="title" value="{{ old('title', $task?->title) }}">
    </p>

    <p>
        <label for="description">Описание:</label><br>
        <textarea id="description" name="description" rows="4">{{ old('description', $task?->description) }}</textarea>
    </p>

    <p>
        <label for="project_id">Проект:</label><br>
        <select id="project_id" name="project_id">
            <option value="" disabled @selected(empty(old('project_id', $task?->project_id)))>— выберите проект —</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected(old('project_id', $task?->project_id) == $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="sprint_id">Спринт:</label><br>
        <select id="sprint_id" name="sprint_id">
            <option value="" @selected(empty(old('sprint_id', $task?->sprint_id)))>— бэклог (без спринта) —</option>
            @foreach ($sprints as $sprint)
                <option value="{{ $sprint->id }}" data-project="{{ $sprint->project_id }}" @selected(old('sprint_id', $task?->sprint_id) == $sprint->id)>
                    {{ $sprint->name }} ({{ $sprint->project?->name }})
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="status_id">Статус:</label><br>
        <select id="status_id" name="status_id">
            <option value="" disabled @selected(empty(old('status_id', $task?->status_id)))>— выберите статус —</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" @selected(old('status_id', $task?->status_id) == $status->id)>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="type_id">Тип:</label><br>
        <select id="type_id" name="type_id">
            <option value="" disabled @selected(empty(old('type_id', $task?->type_id)))>— выберите тип —</option>
            @foreach ($types as $type)
                <option value="{{ $type->id }}" @selected(old('type_id', $task?->type_id) == $type->id)>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="assignee_id">Исполнитель:</label><br>
        <select id="assignee_id" name="assignee_id">
            <option value="" @selected(empty(old('assignee_id', $task?->assignee_id)))>— не назначен —</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('assignee_id', $task?->assignee_id) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="creator_id">Автор:</label><br>
        <select id="creator_id" name="creator_id">
            <option value="" @selected(empty(old('creator_id', $task?->creator_id)))>— не указан —</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('creator_id', $task?->creator_id) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label>Приоритет:</label><br>
        @foreach ([1 => 'low', 2 => 'medium', 3 => 'high', 4 => 'critical'] as $value => $name)
            <label>
                <input type="radio" name="priority" value="{{ $value }}" @checked(old('priority', $task?->priority ?? 2) == $value)>
                {{ $name }} ({{ $value }})
            </label><br>
        @endforeach
    </p>

    <p>
        <label for="story_points">Story points:</label><br>
        <input type="number" id="story_points" name="story_points" step="0.5" min="0" value="{{ old('story_points', $task?->story_points) }}">
    </p>

    <p>
        <label for="due_date">Дедлайн:</label><br>
        <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}">
    </p>

    <p>
        <button type="submit">Сохранить</button>
        <a href="/tasks">Отмена</a>
    </p>
</form>

<script>
    // Показывать только спринты выбранного проекта
    document.addEventListener('DOMContentLoaded', function () {
        var projectSelect = document.getElementById('project_id');
        var sprintSelect = document.getElementById('sprint_id');

        function filterSprints() {
            var pid = projectSelect.value;
            var current = sprintSelect.options[sprintSelect.selectedIndex];
            Array.prototype.forEach.call(sprintSelect.options, function (opt) {
                if (opt.value === '') return;
                opt.hidden = opt.getAttribute('data-project') !== pid;
            });
            // Если выбранный спринт стал недоступен — сбрасываем в бэклог
            if (current && current.value !== '' && current.hidden) {
                sprintSelect.value = '';
            }
        }

        projectSelect.addEventListener('change', filterSprints);
        filterSprints();
    });
</script>
