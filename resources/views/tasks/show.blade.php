@extends('layouts.app')

@section('title', 'Задача #' . $task->id)

@section('content')
    <h1 class="h3 mb-3">{{ $task->title }}</h1>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $task->id }}</dd>

                <dt class="col-sm-3">Описание</dt>
                <dd class="col-sm-9">{{ $task->description ?? '-' }}</dd>

                <dt class="col-sm-3">Проект</dt>
                <dd class="col-sm-9">{{ $task->project?->name ?? '-' }}</dd>

                <dt class="col-sm-3">Спринт</dt>
                <dd class="col-sm-9">{{ $task->sprint?->name ?? 'бэклог (без спринта)' }}</dd>

                <dt class="col-sm-3">Статус</dt>
                <dd class="col-sm-9"><span class="badge bg-secondary">{{ $task->status?->name ?? '-' }}</span></dd>

                <dt class="col-sm-3">Тип</dt>
                <dd class="col-sm-9">{{ $task->type?->name ?? '-' }}</dd>

                <dt class="col-sm-3">Исполнитель</dt>
                <dd class="col-sm-9">{{ $task->assignee?->name ?? 'не назначен' }}</dd>

                <dt class="col-sm-3">Автор</dt>
                <dd class="col-sm-9">{{ $task->creator?->name ?? '-' }}</dd>

                <dt class="col-sm-3">Приоритет</dt>
                <dd class="col-sm-9">{{ $task->priority }}</dd>

                <dt class="col-sm-3">Story points</dt>
                <dd class="col-sm-9">{{ $task->story_points ?? '-' }}</dd>

                <dt class="col-sm-3">Дедлайн</dt>
                <dd class="col-sm-9">{{ $task->due_date?->format('d.m.Y') ?? '-' }}</dd>
            </dl>
        </div>
    </div>

    <h2 class="h5">Метки задачи</h2>
    @if ($task->labels->isEmpty())
        <p class="text-muted">Меток нет.</p>
    @else
        <p>
            @foreach ($task->labels as $label)
                <span class="badge" style="background-color: {{ $label->color ?? '#6c757d' }}">{{ $label->name }}</span>
            @endforeach
        </p>
    @endif

    <h2 class="h5">Комментарии</h2>
    @if ($task->comments->isEmpty())
        <p class="text-muted">Комментариев нет.</p>
    @else
        <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Автор</th>
                    <th>Текст</th>
                    <th>Дата</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($task->comments as $comment)
                    <tr>
                        <td>{{ $comment->id }}</td>
                        <td>{{ $comment->user?->name ?? '-' }}</td>
                        <td>{{ $comment->body }}</td>
                        <td>{{ $comment->created_at?->format('d.m.Y H:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
