@extends('layouts.app')

@section('title', 'Задачи')

@section('content')
    <h1>Задачи</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p><a href="/tasks/create">+ Добавить задачу</a></p>
    <p>Всего: {{ $tasks->count() }}</p>

    @if ($tasks->isEmpty())
        <p>Задач пока нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Проект</th>
                <th>Спринт</th>
                <th>Статус</th>
                <th></th>
            </tr>
            @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td><a href="/tasks/{{ $task->id }}">{{ $task->title }}</a></td>
                    <td>{{ $task->project?->name ?? '-' }}</td>
                    <td>{{ $task->sprint?->name ?? 'бэклог' }}</td>
                    <td>{{ $task->status?->name ?? '-' }}</td>
                    <td>
                        <a href="/tasks/edit/{{ $task->id }}">Редактировать</a> |
                        <a href="/tasks/destroy/{{ $task->id }}" onclick="return confirm('Удалить задачу?')">Удалить</a>
                    </td>
                </tr>
            @endforeach
        </table>

        {{-- Элементы управления пагинацией --}}
        {{ $tasks->links(null, ['perPage' => $perPage]) }}
    @endif
@endsection
