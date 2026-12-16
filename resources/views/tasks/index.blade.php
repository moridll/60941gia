@extends('layouts.app')

@section('title', 'Задачи')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Задачи</h1>
        <a href="/tasks/create" class="btn btn-primary">+ Добавить задачу</a>
    </div>

    <p class="text-muted">Всего: {{ $tasks->total() }}</p>

    @if ($tasks->isEmpty())
        <div class="alert alert-info">Задач пока нет.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Проект</th>
                    <th>Спринт</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td><a href="/tasks/{{ $task->id }}">{{ $task->title }}</a></td>
                        <td>{{ $task->project?->name ?? '-' }}</td>
                        <td>{{ $task->sprint?->name ?? 'бэклог' }}</td>
                        <td><span class="badge bg-secondary">{{ $task->status?->name ?? '-' }}</span></td>
                        <td class="text-end">
                            <a href="/tasks/edit/{{ $task->id }}" class="btn btn-sm btn-warning">Редактировать</a>
                            <a href="/tasks/destroy/{{ $task->id }}" class="btn btn-sm btn-danger"
                               onclick="return confirm('Удалить задачу?')">Удалить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Элементы управления пагинацией --}}
        {{ $tasks->links(null, ['perPage' => $perPage]) }}
    @endif
@endsection
