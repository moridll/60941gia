@extends('layouts.app')

@section('title', 'Метка #' . $label->id)

@section('content')
    <h1 class="h3 mb-3">Метка: {{ $label->name }}</h1>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $label->id }}</dd>

                <dt class="col-sm-3">Цвет</dt>
                <dd class="col-sm-9">
                    <span class="badge" style="background-color: {{ $label->color ?? '#6c757d' }}">{{ $label->color ?? '-' }}</span>
                </dd>
            </dl>
        </div>
    </div>

    <h2 class="h5">Задачи с этой меткой</h2>
    @if ($label->tasks->isEmpty())
        <p class="text-muted">Задач с этой меткой нет.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Спринт</th>
                    <th>Статус</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($label->tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td><a href="/tasks/{{ $task->id }}">{{ $task->title }}</a></td>
                        <td>{{ $task->sprint?->name ?? 'бэклог' }}</td>
                        <td><span class="badge bg-secondary">{{ $task->status?->name ?? '-' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
