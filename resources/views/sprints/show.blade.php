@extends('layouts.app')

@section('title', 'Спринт #' . $sprint->id)

@section('content')
    <h1 class="h3 mb-3">Спринт: {{ $sprint->name }}</h1>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $sprint->id }}</dd>

                <dt class="col-sm-3">Проект</dt>
                <dd class="col-sm-9">{{ $sprint->project?->name ?? '-' }}</dd>

                <dt class="col-sm-3">Начало</dt>
                <dd class="col-sm-9">{{ $sprint->start_date?->format('d.m.Y') }}</dd>

                <dt class="col-sm-3">Окончание</dt>
                <dd class="col-sm-9">{{ $sprint->end_date?->format('d.m.Y') }}</dd>

                <dt class="col-sm-3">Статус</dt>
                <dd class="col-sm-9"><span class="badge bg-secondary">{{ $sprint->status }}</span></dd>
            </dl>
        </div>
    </div>

    <h2 class="h5">Задачи спринта</h2>
    @if ($sprint->tasks->isEmpty())
        <p class="text-muted">Задач пока нет.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Статус</th>
                    <th>Исполнитель</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sprint->tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td><a href="/tasks/{{ $task->id }}">{{ $task->title }}</a></td>
                        <td><span class="badge bg-secondary">{{ $task->status?->name ?? '-' }}</span></td>
                        <td>{{ $task->assignee?->name ?? '-' }}</td>
                        <td class="text-end">
                            <a href="/tasks/{{ $task->id }}" class="btn btn-sm btn-secondary">Показать</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
