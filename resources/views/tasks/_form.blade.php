{{--
    Общая форма задачи (для создания и редактирования).
    Передаёт: $task (nullable), $projects, $sprints, $statuses, $types, $users, $action.
--}}
@php($task = $task ?? null)

<form method="POST" action="{{ $action }}">
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Исправьте ошибки:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Заголовок</label>
        <input type="text" id="title" name="title" value="{{ old('title', $task?->title) }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Описание</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $task?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="project_id" class="form-label">Проект</label>
            <select id="project_id" name="project_id" class="form-select @error('project_id') is-invalid @enderror">
                <option value="" disabled @selected(empty(old('project_id', $task?->project_id)))>— выберите проект —</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected(old('project_id', $task?->project_id) == $project->id)>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
            @error('project_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="sprint_id" class="form-label">Спринт</label>
            <select id="sprint_id" name="sprint_id" class="form-select @error('sprint_id') is-invalid @enderror">
                <option value="" @selected(empty(old('sprint_id', $task?->sprint_id)))>— бэклог (без спринта) —</option>
                @foreach ($sprints as $sprint)
                    <option value="{{ $sprint->id }}" data-project="{{ $sprint->project_id }}"
                            @selected(old('sprint_id', $task?->sprint_id) == $sprint->id)>
                        {{ $sprint->name }} ({{ $sprint->project?->name }})
                    </option>
                @endforeach
            </select>
            @error('sprint_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="status_id" class="form-label">Статус</label>
            <select id="status_id" name="status_id" class="form-select @error('status_id') is-invalid @enderror">
                <option value="" disabled @selected(empty(old('status_id', $task?->status_id)))>— выберите статус —</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}" @selected(old('status_id', $task?->status_id) == $status->id)>
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
            @error('status_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="type_id" class="form-label">Тип</label>
            <select id="type_id" name="type_id" class="form-select @error('type_id') is-invalid @enderror">
                <option value="" disabled @selected(empty(old('type_id', $task?->type_id)))>— выберите тип —</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" @selected(old('type_id', $task?->type_id) == $type->id)>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            @error('type_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="assignee_id" class="form-label">Исполнитель</label>
            <select id="assignee_id" name="assignee_id" class="form-select @error('assignee_id') is-invalid @enderror">
                <option value="" @selected(empty(old('assignee_id', $task?->assignee_id)))>— не назначен —</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(old('assignee_id', $task?->assignee_id) == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('assignee_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="creator_id" class="form-label">Автор</label>
            {{-- Поле заполняется автоматически и не редактируется --}}
            <input type="text" id="creator_id" class="form-control" readonly
                   value="{{ $task ? ($task->creator?->name ?? '—') : auth()->user()->name }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Приоритет</label>
        @foreach ([1 => 'low', 2 => 'medium', 3 => 'high', 4 => 'critical'] as $value => $name)
            <div class="form-check">
                <input type="radio" class="form-check-input" name="priority" value="{{ $value }}"
                       @checked(old('priority', $task?->priority ?? 2) == $value)>
                <label class="form-check-label">{{ $name }} ({{ $value }})</label>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="story_points" class="form-label">Story points</label>
            <input type="number" id="story_points" name="story_points" step="0.5" min="0"
                   value="{{ old('story_points', $task?->story_points) }}"
                   class="form-control @error('story_points') is-invalid @enderror">
            @error('story_points')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="due_date" class="form-label">Дедлайн</label>
            <input type="date" id="due_date" name="due_date"
                   value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}"
                   class="form-control @error('due_date') is-invalid @enderror">
            @error('due_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="/tasks" class="btn btn-secondary">Отмена</a>
    </div>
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
